<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly
/**
 * Reads the dynamic sources and puts what they contain into the fields of a form.
 */
class Yeekit_EL_DY_Frontend
{
    const TEXT_TYPES  = ['textarea', 'text', 'email', 'url', 'tel', 'number', 'password', 'hidden', 'search'];
    const ARRAY_TYPES = ['radio', 'select', 'checkbox'];
    // Never shown in a page, not even to the user they belong to.
    const PRIVATE_USER_KEYS = ['user_pass', 'user_activation_key', 'session_tokens', '_application_passwords'];
    // These read data that belongs to the site, so only trusted users may choose them (see protect_sources).
    const SITE_SOURCES = ['option', 'database', 'csv'];

    function __construct()
    {
        add_filter('elementor_pro/forms/render/item', array($this, 'render_field'), 9999, 3);
        add_filter('elementor/element/is_dynamic_content', array($this, 'is_dynamic_content'), 10, 2);
        add_filter('elementor/document/save/data', array($this, 'protect_sources'), 10, 2);
        add_action('elementor/init', array($this, 'clear_old_cache'), 99);
    }

    /**
     * Elementor keeps the HTML of a form for a day. A form with dynamic fields looks different for every visitor,
     * so it must be left out of that cache. Otherwise the first visitor's data is shown to everybody.
     */
    function is_dynamic_content($is_dynamic, $raw_data)
    {
        if ($is_dynamic || empty($raw_data['settings']['form_fields']) || ! is_array($raw_data['settings']['form_fields'])) {
            return $is_dynamic;
        }
        foreach ($raw_data['settings']['form_fields'] as $item) {
            if (! empty($item['yeekit_dynamic_source']) || (! empty($item['yeekit_dynamic_array_type']) && $item['yeekit_dynamic_array_type'] !== 'disabled')) {
                return true;
            }
        }
        return $is_dynamic;
    }

    /** Pages cached by an older version can hold the data of a visitor. They are removed once after the update. */
    function clear_old_cache()
    {
        if (get_option('yeekit_dynamic_field_version') === YEEKIT_EL_DY_VERSION) {
            return;
        }
        update_option('yeekit_dynamic_field_version', YEEKIT_EL_DY_VERSION);
        if (isset(\Elementor\Plugin::$instance->files_manager)) {
            \Elementor\Plugin::$instance->files_manager->clear_cache();
        }
    }

    /**
     * The sources Option, Database and CSV can read everything on the site. Users who may not write free HTML
     * (authors, contributors) keep what an administrator has set up, but they cannot add such a source themselves.
     */
    function protect_sources($data, $document = null)
    {
        if (empty($data['elements']) || ! is_array($data['elements']) || ! get_current_user_id() || current_user_can('unfiltered_html') || current_user_can('manage_options')) {
            return $data;
        }
        $known = [];
        if ($document && method_exists($document, 'get_elements_data')) {
            $elements = (array) $document->get_elements_data();
            $this->walk_fields($elements, function (&$item) use (&$known) {
                $known[] = $this->source_id($item);
            });
        }
        $this->walk_fields($data['elements'], function (&$item) use ($known) {
            $id = $this->source_id($item);
            if ($id === '' || in_array($id, $known, true)) {
                return;
            }
            $item['yeekit_dynamic_source']     = '';
            $item['yeekit_dynamic_array_type'] = 'disabled';
            unset($item['yeekit_dynamic_source_value'], $item['yeekit_dynamic_array_source']);
        });
        return $data;
    }

    /** Which data of the site a field asks for, or an empty string. */
    private function source_id($item)
    {
        $id = [];
        foreach (['yeekit_dynamic_source', 'yeekit_dynamic_source_value', 'yeekit_dynamic_array_source'] as $name) {
            if (isset($item[$name]) && in_array($item[$name], self::SITE_SOURCES, true)) {
                $id[] = $name . '=' . $item[$name];
            }
        }
        if (! $id) {
            return '';
        }
        foreach (['yeekit_dynamic_key', 'yeekit_dynamic_array_value_key', 'yeekit_dynamic_array_key', 'yeekit_dynamic_array_csv_key', 'yeekit_dynamic_array_db_table', 'yeekit_dynamic_array_db_column'] as $name) {
            $id[] = isset($item[$name]) && is_scalar($item[$name]) ? (string) $item[$name] : '';
        }
        return wp_json_encode($id);
    }

    private function walk_fields(&$elements, $callback)
    {
        foreach ($elements as &$element) {
            if (! empty($element['settings']['form_fields']) && is_array($element['settings']['form_fields'])) {
                foreach ($element['settings']['form_fields'] as &$item) {
                    if (is_array($item)) {
                        $callback($item);
                    }
                }
                unset($item);
            }
            if (! empty($element['elements']) && is_array($element['elements'])) {
                $this->walk_fields($element['elements'], $callback);
            }
        }
    }

    function render_field($item, $item_index, $form)
    {
        $type = isset($item['field_type']) ? $item['field_type'] : '';
        if (in_array($type, self::TEXT_TYPES, true)) {
            return $this->render_text($item, $item_index, $form, $type);
        }
        if (in_array($type, self::ARRAY_TYPES, true)) {
            $mode = $this->setting($item, 'yeekit_dynamic_array_type');
            if ($mode === 'options') {
                return $this->render_options($item, $item_index, $form, $type);
            }
            if ($mode === 'default') {
                $source = $this->setting($item, 'yeekit_dynamic_source_value', 'query_var');
                $value  = $this->to_text($this->read($source, $this->setting($item, 'yeekit_dynamic_array_value_key')), '|');
                return $this->preselect($item, $form, $value);
            }
        }
        return $item;
    }

    private function setting($item, $name, $default = '')
    {
        return isset($item[$name]) && is_scalar($item[$name]) && $item[$name] !== '' ? (string) $item[$name] : $default;
    }

    private function render_text($item, $item_index, $form, $type)
    {
        $source = $this->setting($item, 'yeekit_dynamic_source');
        $key    = $this->setting($item, 'yeekit_dynamic_key');
        if ($source === '' || $key === '') {
            return $item;
        }
        $value = $this->to_text($this->read($source, $key, $type));
        if ($source === 'shortcode') {
            $value = $this->plain($value);
        }
        if ($type === 'email') {
            // A plus sign in a link arrives as a space.
            $value = str_replace(' ', '+', trim($value));
        }
        if ($value === '') {
            return $item;
        }
        if ($type === 'textarea') {
            // Elementor prints the text of a textarea as it is.
            $item['field_value'] = esc_textarea($value);
            return $item;
        }
        $form->add_render_attribute('input' . $item_index, 'value', $value, true);
        $item['field_value'] = $value;
        return $item;
    }

    private function render_options($item, $item_index, $form, $type)
    {
        $source = $this->setting($item, 'yeekit_dynamic_array_source');
        $key    = $this->setting($item, 'yeekit_dynamic_array_key');
        if ($source === '') {
            // The version without Pro does not save its default source (URL Parameter), and with Pro the default is empty.
            $raw    = (array) $form->get_data('settings');
            $raw    = isset($raw['form_fields'][$item_index]) ? $raw['form_fields'][$item_index] : [];
            $key    = $this->setting($raw, 'yeekit_dynamic_array_key');
            $source = 'query_var';
        }
        switch ($source) {
            case 'post_type':
                $options = $this->posts($this->setting($item, 'yeekit_dynamic_array_post_type_key', 'post'), $item);
                break;
            case 'taxonomy':
                $options = $this->terms($this->setting($item, 'yeekit_dynamic_array_taxonomy_key', 'category'), $this->setting($item, 'yeekit_dynamic_array_taxonomy_value', 'name'));
                break;
            case 'database':
                $options = array_map(function ($value) {
                    return [$value, $value];
                }, $this->column($this->setting($item, 'yeekit_dynamic_array_db_table'), $this->setting($item, 'yeekit_dynamic_array_db_column')));
                break;
            case 'csv':
                $options = $this->lines($this->csv($this->setting($item, 'yeekit_dynamic_array_csv_key')));
                break;
            case 'shortcode':
                $options = $this->lines($this->breaks_to_lines($this->to_text($this->read($source, $key), "\n")));
                break;
            default:
                $value = $this->to_text($this->read($source, $key), "\n");
                if (in_array($source, ['query_var', 'cookie'], true)) {
                    $value = str_replace('|', "\n", $value);
                }
                $options = $this->lines($value);
        }
        if ($options) {
            $lines = [];
            if ($type === 'select') {
                // Keep a first line like "Please choose|", so that a required select has to be answered.
                $first = preg_split('/\r\n|\r|\n/', $this->setting($item, 'field_options'));
                if (preg_match('/^[^|]*\|\s*$/', $first[0])) {
                    $lines[] = trim($first[0]);
                }
            }
            foreach ($options as $option) {
                $lines[] = $this->line($option[0], $option[1], $type);
            }
            $item['field_options'] = implode("\n", $lines);
        }
        return $this->preselect($item, $form, $this->setting($item, 'field_value'));
    }

    /** One line for Elementor: "Label" or "Label|Value". Everything is made safe here, because Elementor prints the labels of radio buttons and checkboxes as they are. */
    private function line($label, $value, $type)
    {
        $value = str_replace('|', '&#124;', $this->plain($value));
        $text  = str_replace('|', '&#124;', $this->plain($label));
        $label = $type === 'select' ? $text : str_replace(['|', "\r", "\n"], ['&#124;', '', ' '], trim(wp_kses_post($label)));
        return $label === $value && strpos($label, '&#124;') === false ? $label : $label . '|' . $value;
    }

    /** Lines of text → [label, value]. A line can be written as "Label|Value", like in Elementor. */
    private function lines($lines)
    {
        $options = [];
        foreach (is_array($lines) ? $lines : preg_split('/\r\n|\r|\n/', (string) $lines) as $line) {
            $line = trim((string) $line);
            if ($line === '') {
                continue;
            }
            $parts     = array_map('trim', explode('|', $line));
            $options[] = [$parts[0], isset($parts[1]) ? $parts[1] : $parts[0]];
        }
        return $options;
    }

    /** Selects the options named in $wanted. Several can be given for checkboxes and multiple selects: a|b or a,b. */
    private function preselect($item, $form, $wanted)
    {
        $wanted = trim((string) $wanted);
        if ($wanted === '') {
            return $item;
        }
        $type    = $item['field_type'];
        $several = $type === 'checkbox' || ($type === 'select' && ! empty($item['allow_multiple']));
        $options = [];
        foreach (preg_split('/\r\n|\r|\n/', $this->setting($item, 'field_options')) as $i => $line) {
            $parts       = explode('|', $line);
            $label       = $this->plain($parts[0]);
            $options[$i] = [isset($parts[1]) ? $this->plain($parts[1]) : $label, $label];
        }
        $found = $this->find_option($options, $wanted);
        $found = $found === null ? [] : [$found];
        if (! $found && $several) {
            foreach (preg_split('/[|,\n]/', $wanted) as $one) {
                $i = $this->find_option($options, trim($one));
                if ($i !== null) {
                    $found[] = $i;
                }
            }
        }
        if (! $found) {
            return $item;
        }
        foreach (array_unique($found) as $i) {
            $id = esc_attr($item['custom_id']) . $i;
            if ($type === 'select') {
                $form->add_render_attribute($id, 'selected', 'selected', true);
            } else {
                $form->add_render_attribute($id, 'checked', 'checked', true);
            }
        }
        // Elementor compares field_value with every option itself. This is done now.
        $item['field_value'] = '';
        return $item;
    }

    private function find_option($options, $wanted)
    {
        if ($wanted === '') {
            return null;
        }
        $lower = function ($text) {
            return function_exists('mb_strtolower') ? mb_strtolower($text) : strtolower($text);
        };
        foreach ([[0, false], [0, true], [1, true]] as $rule) {
            foreach ($options as $i => $option) {
                $text = $option[$rule[0]];
                if ($text !== '' && ($rule[1] ? $lower($text) === $lower($wanted) : $text === $wanted)) {
                    return $i;
                }
            }
        }
        return null;
    }

    /** Text without tags and HTML entities. */
    private function plain($text)
    {
        $text = html_entity_decode(wp_strip_all_tags($this->breaks_to_lines((string) $text)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(str_replace("\xC2\xA0", ' ', $text));
    }

    private function breaks_to_lines($text)
    {
        $text = preg_replace('#\s*<br\s*/?>\s*#i', "\n", (string) $text);
        return preg_replace('#\s*</(p|li|div|h[1-6])>\s*#i', "\n", $text);
    }

    private function to_text($value, $glue = ', ')
    {
        if (is_array($value)) {
            $value = implode($glue, array_filter(array_map(function ($one) {
                return is_scalar($one) && ! is_bool($one) ? (string) $one : '';
            }, $value), 'strlen'));
        }
        return is_scalar($value) && ! is_bool($value) ? (string) $value : '';
    }

    /** The value of a source that has a key. The result is not escaped. */
    private function read($source, $key, $type = 'text')
    {
        $key = trim((string) $key);
        if ($key === '') {
            return '';
        }
        switch ($source) {
            case 'query_var':
            case 'cookie':
                return $this->request($source === 'cookie' ? $_COOKIE : $_GET, $key, $type); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            case 'option':
                return get_option($key, '');
            case 'time':
                return current_time($key);
            case 'shortcode':
                return do_shortcode($key);
            case 'user_meta':
                $user = wp_get_current_user();
                if (! $user->exists() || in_array($key, self::PRIVATE_USER_KEYS, true)) {
                    return '';
                }
                $this->do_not_cache_page();
                return $user->has_prop($key) ? $user->get($key) : get_user_meta($user->ID, $key, true);
            case 'post_meta':
                if (! is_singular()) {
                    return '';
                }
                $value = get_post_meta(get_the_ID(), $key, true);
                return $value === '' ? get_post_meta(get_the_ID(), sanitize_key($key), true) : $value;
        }
        return '';
    }

    /** A value of the visitor's link or cookie. */
    private function request($from, $key, $type)
    {
        if (! isset($from[$key])) {
            // PHP writes utm.source as utm_source.
            $key = str_replace(['.', ' '], '_', $key);
        }
        if (! isset($from[$key]) || $from[$key] === '') {
            return '';
        }
        $this->do_not_cache_page();
        $value = wp_unslash($from[$key]);
        $clean = function ($one) use ($type) {
            if (! is_scalar($one)) {
                return '';
            }
            if ($type === 'url') {
                return esc_url_raw(trim((string) $one));
            }
            return $type === 'textarea' ? sanitize_textarea_field($one) : sanitize_text_field($one);
        };
        return is_array($value) ? array_map($clean, $value) : $clean($value);
    }

    /** Tells page cache plugins that this page belongs to one visitor. */
    private function do_not_cache_page()
    {
        if (! defined('DONOTCACHEPAGE')) {
            define('DONOTCACHEPAGE', true); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound
        }
    }

    private function posts($post_type, $item)
    {
        $by_title = $this->setting($item, 'yeekit_dynamic_array_post_type_oderby') === 'yes';
        $use      = $this->setting($item, 'yeekit_dynamic_array_post_type_value', 'title');
        $meta     = $this->setting($item, 'yeekit_dynamic_array_post_type_meta');
        $posts    = get_posts([
            'post_type'              => $post_type,
            'posts_per_page'         => -1,
            // Files in the Media Library have the status "inherit".
            'post_status'            => $post_type === 'attachment' ? 'inherit' : 'publish',
            'orderby'                => $by_title ? 'title' : 'date',
            'order'                  => $by_title ? 'ASC' : 'DESC',
            'suppress_filters'       => false,
            'update_post_term_cache' => false,
            'update_post_meta_cache' => $use === 'meta',
        ]);
        $options = [];
        foreach ($posts as $post) {
            if (trim($post->post_title) === '') {
                continue;
            }
            $value = $post->post_title;
            if ($use === 'id') {
                $value = $post->ID;
            } elseif ($use === 'slug') {
                $value = $post->post_name;
            } elseif ($use === 'meta' && $meta !== '') {
                $value = $this->to_text(get_post_meta($post->ID, $meta, true));
                $value = $value === '' ? $post->post_title : $value;
            }
            $options[] = [$post->post_title, $value];
        }
        return $options;
    }

    private function terms($taxonomy, $use)
    {
        $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]);
        if (is_wp_error($terms) || ! is_array($terms)) {
            return [];
        }
        return array_map(function ($term) use ($use) {
            return [$term->name, $use === 'id' ? $term->term_id : ($use === 'slug' ? $term->slug : $term->name)];
        }, $terms);
    }

    private function column($table, $column)
    {
        global $wpdb;
        $table  = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        $column = preg_replace('/[^a-zA-Z0-9_]/', '', $column);
        if ($table === '' || $column === '') {
            return [];
        }
        $cache_key = md5($table . '.' . $column);
        $values    = wp_cache_get($cache_key, 'yee_addons_db');
        if (! is_array($values)) {
            $hide   = $wpdb->suppress_errors(true);
            $values = $wpdb->get_col("SELECT DISTINCT `{$column}` FROM `{$table}`"); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, PluginCheck.Security.DirectDB.UnescapedDBParameter
            $wpdb->suppress_errors($hide);
            $values = array_values(array_filter((array) $values, function ($value) {
                return trim((string) $value) !== '';
            }));
            wp_cache_set($cache_key, $values, 'yee_addons_db', 5 * MINUTE_IN_SECONDS);
        }
        return $values;
    }

    /** All cells of a CSV file. */
    private function csv($file)
    {
        $file = trim($file);
        if ($file === '') {
            return [];
        }
        $text = '';
        if (preg_match('#^https?://#i', $file)) {
            $uploads = wp_get_upload_dir();
            $strip   = function ($url) {
                return preg_replace(['#^https?:#i', '/[?\#].*$/'], '', $url);
            };
            $path = '';
            if (strpos($strip($file), $strip($uploads['baseurl']) . '/') === 0) {
                $path = $uploads['basedir'] . rawurldecode(substr($strip($file), strlen($strip($uploads['baseurl']))));
            }
            if ($path !== '' && strpos($path, '..') === false && is_file($path)) {
                $text = (string) file_get_contents($path); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
            } else {
                $text = $this->download($file);
            }
        } elseif (is_file($file) && is_readable($file)) {
            $text = (string) file_get_contents($file); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
        }
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
        if (trim($text) === '') {
            return [];
        }
        $cells  = [];
        $stream = fopen('php://temp', 'r+'); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
        fwrite($stream, str_replace(["\r\n", "\r"], "\n", $text)); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
        rewind($stream);
        while (($row = fgetcsv($stream, 0, ',', '"', '\\')) !== false) {
            foreach ($row as $cell) {
                $cells[] = str_replace("\n", ' ', (string) $cell);
            }
        }
        fclose($stream); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
        return $cells;
    }

    /** A file from another website is asked for every five minutes at most. If that site is down, the last copy is used. */
    private function download($url)
    {
        $name  = 'yeekit_dy_csv_' . md5($url);
        $saved = get_transient($name);
        if (is_array($saved) && time() - $saved['time'] < 5 * MINUTE_IN_SECONDS) {
            return $saved['text'];
        }
        $response = wp_remote_get($url, ['timeout' => 10]);
        $text     = '';
        if (! is_wp_error($response) && (int) wp_remote_retrieve_response_code($response) === 200) {
            $text = wp_remote_retrieve_body($response);
        }
        if (preg_match('/^\s*<(!doctype|html)/i', $text)) {
            $text = ''; // A web page, not a CSV file.
        }
        if ($text === '' && is_array($saved)) {
            $text = $saved['text'];
        }
        set_transient($name, ['time' => time(), 'text' => $text], DAY_IN_SECONDS);
        return $text;
    }
}
new Yeekit_EL_DY_Frontend;
