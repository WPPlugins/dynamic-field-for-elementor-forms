<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly
class Yeekit_EL_DY_Action
{
    private $allowed_types = ['textarea', 'text', 'email', 'url', 'tel', 'number', 'url', 'password', 'hidden', 'search'];
    private $allowed_types_array = ['radio', 'select', 'checkbox'];
    function __construct()
    {
        add_action('elementor/element/form/section_form_fields/before_section_end', array($this, "settings"), 10, 2);
        add_filter('elementor_pro/forms/render/item', array($this, "render_dynamic_field_value"), 9999, 3);
        add_action('elementor/editor/after_enqueue_scripts', array($this, "remove_cache_editor"));
    }
    function remove_cache_editor()
    {
        \Elementor\Plugin::$instance->files_manager->clear_cache();
    }
    function settings($widget, $args)
    {
        $elementor = \Elementor\Plugin::instance();
        $control_data = $elementor->controls_manager->get_control_from_stack($widget->get_unique_name(), 'form_fields');
        if (is_wp_error($control_data)) {
            return;
        }
        $allowed_types = $this->allowed_types;
        $allowed_types_array = $this->allowed_types_array;
        $options_post_types = [];
        $post_types = get_post_types(
            ['public' => true],
            'objects'
        );
        foreach ($post_types as $type => $obj) {
            $options_post_types[$type] = $obj->labels->singular_name;
        }
        $options_taxonomies = [];
        $taxonomies = get_taxonomies(
            ['public' => true],
            'objects'
        );
        foreach ($taxonomies as $tax => $obj) {
            $options_taxonomies[$tax] = $obj->labels->singular_name;
        }
        $field_controls = [
            'yeekit_dynamic_source' => [
                'name'    => 'yeekit_dynamic_source',
                'label'   => __('Dynamic Source', 'dynamic-field-for-elementor-forms'),
                'type'    => "yeekit_select_dynamic",
                'options' => [
                    ''          => __('Default', 'dynamic-field-for-elementor-forms'),
                    'query_var' => __('URL Parameter', 'dynamic-field-for-elementor-forms'),
                    'user_meta' => __('User Meta', 'dynamic-field-for-elementor-forms'),
                    'post_meta' => __('Post Meta', 'dynamic-field-for-elementor-forms'),
                    'option'    => __('Option', 'dynamic-field-for-elementor-forms'),
                    'time'    => __('Current Date/Time', 'dynamic-field-for-elementor-forms'),
                ],
                'options_pro' => array(
                    'cookie'    => __('Cookie (Pro)', 'dynamic-field-for-elementor-forms'),
                    'shortcode'    => __('Shortcode (Pro)', 'dynamic-field-for-elementor-forms'),
                ),
                'default'      => '',
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
                'condition'    => [
                    'field_type' => $allowed_types,
                ],
            ],
            'yeekit_dynamic_key' => [
                'name'      => 'yeekit_dynamic_key',
                'label'     => __('Dynamic Key', 'dynamic-field-for-elementor-forms'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'condition' => [
                    'yeekit_dynamic_source!' => '',
                    'field_type'             => $allowed_types,
                ],
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
            ],
            'yeekit_dynamic_array_type' => [
                'name'      => 'yeekit_dynamic_array_type',
                'label'     => __('Dynamic type', 'dynamic-field-for-elementor-forms'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    "disabled" => "Disabled",
                    "default" => "Default Value",
                    "options" => "Options"
                ],
                'default' => "disabled",
                'condition' => [
                    'field_type'             => $allowed_types_array,
                ],
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
            ],
            'yeekit_dynamic_source_value' => [
                'name'    => 'yeekit_dynamic_source_value',
                'label'   => __('Dynamic Source', 'dynamic-field-for-elementor-forms'),
                'type'    => "yeekit_select_dynamic",
                'options' => [
                    'query_var' => __('URL Parameter', 'dynamic-field-for-elementor-forms'),
                    'user_meta' => __('User Meta', 'dynamic-field-for-elementor-forms'),
                    'post_meta' => __('Post Meta', 'dynamic-field-for-elementor-forms'),
                    'option'    => __('Option', 'dynamic-field-for-elementor-forms'),
                    'time'    => __('Current Date/Time', 'dynamic-field-for-elementor-forms'),
                ],
                'options_pro' => array(
                    'cookie'    => __('Cookie (Pro)', 'dynamic-field-for-elementor-forms'),
                    'shortcode'    => __('Shortcode (Pro)', 'dynamic-field-for-elementor-forms'),
                ),
                'default'      => 'query_var',
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
                'condition'    => [
                    'field_type' => $allowed_types_array,
                    'yeekit_dynamic_array_type' => 'default',
                ],
            ],
            'yeekit_dynamic_array_value_key' => [
                'name'      => 'yeekit_dynamic_array_value_key',
                'label'     => __('Dynamic Key', 'dynamic-field-for-elementor-forms'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'condition' => [
                    'yeekit_dynamic_array_type' => 'default',
                    'field_type'                  => $allowed_types_array,
                ],
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
            ],
            'yeekit_dynamic_array_source' => [
                'name'    => 'yeekit_dynamic_array_source',
                'label'   => __('Dynamic Source', 'dynamic-field-for-elementor-forms'),
                'type'    => "yeekit_select_dynamic",
                'options' => [
                    'query_var' => __('URL Parameter', 'dynamic-field-for-elementor-forms'),
                    'taxonomy'  => __('Taxonomy', 'dynamic-field-for-elementor-forms'),
                    'post_type' => __('Post Type', 'dynamic-field-for-elementor-forms'),
                    'option'    => __('Option', 'dynamic-field-for-elementor-forms'),
                ],
                'options_pro' => array(
                    'cookie'    => __('Cookie (Pro)', 'dynamic-field-for-elementor-forms'),
                    'shortcode'    => __('Shortcode (Pro)', 'dynamic-field-for-elementor-forms'),
                    'csv'       => __('.CSV (Pro)', 'dynamic-field-for-elementor-forms'),
                    'database'  => __('Database (Pro)', 'dynamic-field-for-elementor-forms'),
                ),
                'default'      => 'query_var',
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
                'condition'    => [
                    'field_type' => $allowed_types_array,
                    'yeekit_dynamic_array_type' => 'options'
                ],
            ],
            'yeekit_dynamic_array_key' => [
                'name'      => 'yeekit_dynamic_array_key',
                'label'     => __('Dynamic Key', 'dynamic-field-for-elementor-forms'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'condition' => [
                    'yeekit_dynamic_array_source' => ['query_var', 'cookie'],
                    'yeekit_dynamic_array_type' => 'options',
                    'field_type'                  => $allowed_types_array,
                ],
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
            ],
            'yeekit_dynamic_array_post_type_key' => [
                'name'      => 'yeekit_dynamic_array_post_type_key',
                'label'     => __('Post Type', 'dynamic-field-for-elementor-forms'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => $options_post_types,
                'default'   => 'post',
                'condition' => [
                    'yeekit_dynamic_array_source!' => '',
                    'yeekit_dynamic_array_source'  => 'post_type',
                    'yeekit_dynamic_array_type' => 'options',
                    'field_type'                   => $allowed_types_array,
                ],
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
            ],
            'yeekit_dynamic_array_post_type_oderby' => [
                'name'      => 'yeekit_dynamic_array_post_type_oderby',
                'label'     => __('Order By Title', 'dynamic-field-for-elementor-forms'),
                'type'      => \Elementor\Controls_Manager::SWITCHER,
                'default'   => 'no',
                'condition' => [
                    'yeekit_dynamic_array_source!' => '',
                    'yeekit_dynamic_array_source'  => 'post_type',
                    'yeekit_dynamic_array_type' => 'options',
                    'field_type'                   => $allowed_types_array,
                ],
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
            ],
            'yeekit_dynamic_array_taxonomy_key' => [
                'name'      => 'yeekit_dynamic_array_taxonomy_key',
                'label'     => __('Taxonomy', 'dynamic-field-for-elementor-forms'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => $options_taxonomies,
                'default'   => 'category',
                'condition' => [
                    'yeekit_dynamic_array_source!' => '',
                    'yeekit_dynamic_array_source'  => 'taxonomy',
                    'yeekit_dynamic_array_type' => 'options',
                    'field_type'                   => $allowed_types_array,
                ],
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
            ],
            'yeekit_dynamic_array_csv_key' => [
                'name'      => 'yeekit_dynamic_array_csv_key',
                'label'     => __('CSV File (URL or Path )', 'dynamic-field-for-elementor-forms'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'condition' => [
                    'yeekit_dynamic_array_source' => 'csv',
                    'yeekit_dynamic_array_type' => 'options',
                    'field_type'                  => $allowed_types_array,
                ],
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
            ],
            'yeekit_dynamic_array_db_table' => [
                'name'        => 'yeekit_dynamic_array_db_table',
                'label'       => __('Database Table', 'dynamic-field-for-elementor-forms'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __('e.g. wp_posts', 'dynamic-field-for-elementor-forms'),
                'condition'   => [
                    'yeekit_dynamic_array_source' => 'database',
                    'yeekit_dynamic_array_type' => 'options',
                    'field_type'                  => $allowed_types_array,
                ],
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
            ],
            'yeekit_dynamic_array_db_column' => [
                'name'        => 'yeekit_dynamic_array_db_column',
                'label'       => __('Database Column', 'dynamic-field-for-elementor-forms'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __('e.g. post_title', 'dynamic-field-for-elementor-forms'),
                'condition'   => [
                    'yeekit_dynamic_array_source' => 'database',
                    'yeekit_dynamic_array_type' => 'options',
                    'field_type'                  => $allowed_types_array,
                ],
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
            ],
        ];
        $control_data['fields'] = $this->inject_field_controls($control_data['fields'], $field_controls);
        $widget->update_control('form_fields', $control_data);
    }
    function get_dynamic_value($source, $key, $array = false, $settings = [])
    {
        $value = '';
        switch ($source) {
            case 'query_var':
                if (! empty($_GET[$key])) { //phpcs:ignore WordPress.Security.NonceVerification.Recommended
                    $value = sanitize_text_field(wp_unslash($_GET[$key])); //phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Recommended
                    if ($array) {
                        $value = str_replace('|', "\n", $value);
                    }
                }
                break;
            case 'option':
                $value = get_option($key);
                break;
            case 'time':
                $value =  current_time($key);
                break;
            case 'shortcode':
                $value = do_shortcode($key);
                break;
            case 'user_meta':
                $user_id = get_current_user_id();
                if ($user_id && ! empty($key)) {
                    $user_id = get_current_user_id();
                    if ($user_id && ! empty($key)) {
                        $user = get_userdata($user_id);
                        if ($user && isset($user->$key)) {
                            $value = $user->$key;
                        } else {
                            // fallback usermeta
                            $value = get_user_meta($user_id, $key, true);
                        }
                    }
                }
                break;
            case 'post_meta':
                if (is_singular() && ! empty($key)) {
                    $value = get_post_meta(get_the_ID(), sanitize_key($key), true);
                }
                break;
            case 'cookie':
                if (! empty($_COOKIE[$key])) {
                    $value = sanitize_text_field(wp_unslash($_COOKIE[$key]));
                    if ($array) {
                        $value = str_replace('|', "\n", $value);
                    }
                }
                break;
            case 'taxonomy':
                if (! empty($key)) {
                    $terms = get_terms([
                        'taxonomy'   => $key,
                        'hide_empty' => false,
                    ]);
                    if (! is_wp_error($terms)) {
                        $value = wp_list_pluck($terms, 'name');
                        if ($array) {
                            $value = implode("\n", $value);
                        }
                    }
                }
                break;
            case 'post_type':
                if (! empty($key)) {
                    if (isset($settings['yeekit_dynamic_array_post_type_oderby']) && $settings['yeekit_dynamic_array_post_type_oderby'] == 'yes') {
                        $posts = get_posts([
                            'post_type'      => $key,
                            'posts_per_page' => -1,
                            'post_status'    => 'publish',
                            'orderby'        => 'title',
                            'order'          => 'ASC',
                        ]);
                    } else {
                        $posts = get_posts([
                            'post_type'      => $key,
                            'posts_per_page' => -1,
                            'post_status'    => 'publish',
                        ]);
                    }
                    if ($posts) {
                        $value = wp_list_pluck($posts, 'post_title');
                        if ($array) {
                            $value = implode("\n", $value);
                        }
                    }
                }
                break;
            case 'database':
                global $wpdb;
                if (!empty($key) && is_array($key) && !empty($key['table']) && !empty($key['column'])) {
                    $table  = preg_replace('/[^a-zA-Z0-9_]/', '', $key['table']);
                    $column = preg_replace('/[^a-zA-Z0-9_]/', '', $key['column']);
                    $cache_key   = md5($table . '_' . $column);
                    $cache_group = 'yee_addons_db';
                    $results = wp_cache_get($cache_key, $cache_group);
                    if (false === $results) {
                        $results = $wpdb->get_col("SELECT DISTINCT {$column} FROM {$table}"); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, PluginCheck.Security.DirectDB.UnescapedDBParameter
                        if (!is_array($results)) {
                            $results = array();
                        }
                        wp_cache_set($cache_key, $results, $cache_group, 3600);
                    }
                    if (!empty($results)) {
                        $value = $results;
                        if ($array) {
                            $value = implode("\n", $results);
                        }
                    }
                }
                break;
            case 'csv':
                if (! empty($key)) {
                    $rows = [];
                    if (filter_var($key, FILTER_VALIDATE_URL)) {
                        // Handle URL
                        $response = wp_remote_get($key);
                        if (! is_wp_error($response) && ! empty($response['body'])) {
                            $rows = array_map('str_getcsv', explode("\n", trim($response['body'])));
                        }
                    } elseif (file_exists($key)) {
                        // Handle local file path
                        $rows = array_map('str_getcsv', file($key));
                    }
                    if (! empty($rows)) {
                        $flat = [];
                        foreach ($rows as $row) {
                            $flat = array_merge($flat, $row);
                        }
                        $value = $flat;
                        if ($array) {
                            $value = implode("\n", $flat);
                        }
                    }
                }
                break;
        }
        return $value;
    }
    function render_dynamic_field_value($item, $item_index, $form)
    {
        $allowed_types = $this->allowed_types;
        $allowed_types_array = $this->allowed_types_array;
        if (in_array($item["field_type"], $allowed_types)) {
            if (empty($item['yeekit_dynamic_source']) || empty($item['yeekit_dynamic_key'])) {
                return $item;
            }
            $value = $this->get_dynamic_value($item['yeekit_dynamic_source'], $item['yeekit_dynamic_key']);
            if ($value !== '') {
                $form->add_render_attribute('input' . $item_index, 'value', $value, true);
                $item['field_value'] = $value;  // default hiển thị
            }
        } elseif (in_array($item["field_type"], $allowed_types_array)) {
            if ($item['yeekit_dynamic_array_type'] == "options") {
                $key = $item['yeekit_dynamic_array_key'];
                switch ($item['yeekit_dynamic_array_source']) {
                    case "post_type":
                        $key = $item['yeekit_dynamic_array_post_type_key'];
                        break;
                    case "taxonomy":
                        $key = $item['yeekit_dynamic_array_taxonomy_key'];
                        break;
                    case "csv":
                        $key = isset($item['yeekit_dynamic_array_csv_key']) ? $item['yeekit_dynamic_array_csv_key'] : '';
                        break;
                    case "database":
                        $key = [
                            'table'  => isset($item['yeekit_dynamic_array_db_table']) ? $item['yeekit_dynamic_array_db_table'] : '',
                            'column' => isset($item['yeekit_dynamic_array_db_column']) ? $item['yeekit_dynamic_array_db_column'] : '',
                        ];
                        break;
                }
                $value = $this->get_dynamic_value($item['yeekit_dynamic_array_source'], $key, true, $item);
                if ($value != "") {
                    $item['field_options'] = $value;
                }
            } else if ($item['yeekit_dynamic_array_type'] == "default") {
                $key = $item['yeekit_dynamic_array_value_key'];
                $value = $this->get_dynamic_value($item['yeekit_dynamic_source_value'], $key);
                if ($value !== '') {
                    $item['field_value'] = $value;
                }
            }
        }
        return $item;
    }
    function inject_field_controls($array, $controls_to_inject)
    {
        $keys = array_keys($array);
        $key_index = array_search('required', $keys) + 1;
        return array_merge(
            array_slice($array, 0, $key_index, true),
            $controls_to_inject,
            array_slice($array, $key_index, null, true)
        );
    }
}
new Yeekit_EL_DY_Action;
