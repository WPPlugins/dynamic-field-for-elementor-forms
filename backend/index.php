<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly
class Yeekit_EL_DY_Action
{
    function __construct()
    {
        add_action('elementor/element/form/section_form_fields/before_section_end', array($this, "settings"), 10, 2);
    }
    function settings($widget, $args)
    {
        $elementor = \Elementor\Plugin::instance();
        $control_data = $elementor->controls_manager->get_control_from_stack($widget->get_unique_name(), 'form_fields');
        if (is_wp_error($control_data)) {
            return;
        }
        $allowed_types = Yeekit_EL_DY_Frontend::TEXT_TYPES;
        $allowed_types_array = Yeekit_EL_DY_Frontend::ARRAY_TYPES;
        $post_types = get_post_types(
            ['public' => true],
            'objects'
        );
        $options_post_types = $this->names($post_types);
        $taxonomies = get_taxonomies(
            ['public' => true],
            'objects'
        );
        $options_taxonomies = $this->names($taxonomies);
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
                    'yeekit_dynamic_array_source' => ['query_var', 'cookie', 'option', 'shortcode'],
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
            'yeekit_dynamic_array_post_type_value' => [
                'name'      => 'yeekit_dynamic_array_post_type_value',
                'label'     => __('Option Value', 'dynamic-field-for-elementor-forms'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'title' => __('Title', 'dynamic-field-for-elementor-forms'),
                    'slug'  => __('Slug', 'dynamic-field-for-elementor-forms'),
                    'id'    => __('ID', 'dynamic-field-for-elementor-forms'),
                    'meta'  => __('Custom Field', 'dynamic-field-for-elementor-forms'),
                ],
                'default'   => 'title',
                'description' => __('Visitors always see the title. This is what the form sends.', 'dynamic-field-for-elementor-forms'),
                'condition' => [
                    'yeekit_dynamic_array_source'  => 'post_type',
                    'yeekit_dynamic_array_type' => 'options',
                    'field_type'                   => $allowed_types_array,
                ],
                'inner_tab'    => 'form_fields_advanced_tab',
                'tabs_wrapper' => 'form_fields_tabs',
            ],
            'yeekit_dynamic_array_post_type_meta' => [
                'name'      => 'yeekit_dynamic_array_post_type_meta',
                'label'     => __('Custom Field Name', 'dynamic-field-for-elementor-forms'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'condition' => [
                    'yeekit_dynamic_array_source'  => 'post_type',
                    'yeekit_dynamic_array_post_type_value' => 'meta',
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
            'yeekit_dynamic_array_taxonomy_value' => [
                'name'      => 'yeekit_dynamic_array_taxonomy_value',
                'label'     => __('Option Value', 'dynamic-field-for-elementor-forms'),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'name' => __('Name', 'dynamic-field-for-elementor-forms'),
                    'slug' => __('Slug', 'dynamic-field-for-elementor-forms'),
                    'id'   => __('ID', 'dynamic-field-for-elementor-forms'),
                ],
                'default'   => 'name',
                'description' => __('Visitors always see the name. This is what the form sends.', 'dynamic-field-for-elementor-forms'),
                'condition' => [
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
    /** Names for a list. Two with the same name (Category of posts and of products) get their key behind it. */
    private function names($objects)
    {
        $names = [];
        foreach ($objects as $key => $object) {
            $names[$key] = $object->labels->singular_name;
        }
        $count = array_count_values($names);
        foreach ($names as $key => $name) {
            if ($count[$name] > 1) {
                $names[$key] = $name . ' (' . $key . ')';
            }
        }
        return $names;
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
