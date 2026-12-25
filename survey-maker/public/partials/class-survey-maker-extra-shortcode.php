<?php

class Ays_Survey_Maker_Extra_Shortcodes_Public {
    protected $plugin_name;
    private $version;

    private $html_class_prefix = 'ays-survey-extra-shortcodes-';
    private $html_name_prefix = 'ays-survey-';
    private $name_prefix = 'ays_survey_';
    private $unique_id;
    private $unique_id_in_class;
    protected $default_texts;

    public function __construct($plugin_name, $version){

        $this->plugin_name = $plugin_name;
        $this->version = $version;
        $shortcodes = array( 
            "user_first_name",
            "user_last_name" ,
            "user_nick_name" ,
            "user_display_name" ,
            "user_email" ,
            "user_wordpress_roles" ,
            "passed_users_count" ,
            "title" ,
            "category_title" ,
            "category_description" ,
            "creation_date" ,
            "modified_date" ,
            "last_submission_date" ,
            "sections_count" ,
            "questions_count" ,
            "categories_count" ,
            "all_questions_count" ,
            "current_author" ,
        );

        foreach($shortcodes as $shortcode){
            add_shortcode('ays_survey_'.$shortcode, array($this, 'ays_generate_'.$shortcode.'_method'));
        }
    }

    
        
    /*
    ==========================================
        Show users firstname | Start
    ==========================================
    */
    public function ays_generate_user_first_name_method(){

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $unique_id;

        $user_first_name_html = "";
        if(is_user_logged_in()){
            $user_first_name_html = $this->ays_generate_users_html('first');
        }
        return str_replace(array("\r\n", "\n", "\r"), "\n", $user_first_name_html);
    }
    /*
    ==========================================
        Show users firstname | End
    ==========================================
    */

    /*
    ==========================================
        Show users lastname | Start
    ==========================================
    */
    public function ays_generate_user_last_name_method(){

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $unique_id;

        $user_last_name_html = "";
        if(is_user_logged_in()){
            $user_last_name_html = $this->ays_generate_users_html('last');
        }
        return str_replace(array("\r\n", "\n", "\r"), "\n", $user_last_name_html);
    }
        /*
    ==========================================
        Show users lastname | End
    ==========================================
    */
    /*
    ==========================================
        Show users displayname | Start
    ==========================================
    */
    public function ays_generate_user_display_name_method(){

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $unique_id;

        $user_last_name_html = "";
        if(is_user_logged_in()){
            $user_last_name_html = $this->ays_generate_users_html('display');
        }
        return str_replace(array("\r\n", "\n", "\r"), "\n", $user_last_name_html);
    }
        /*
    ==========================================
        Show users displayname | End
    ==========================================
    */
    /*
    ==========================================
        Show users nick name | Start
    ==========================================
    */
    public function ays_generate_user_nick_name_method(){

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $unique_id;

        $user_last_name_html = "";
        if(is_user_logged_in()){
            $user_last_name_html = $this->ays_generate_users_html('nick');
        }
        return str_replace(array("\r\n", "\n", "\r"), "\n", $user_last_name_html);
    }
    /*
    ==========================================
        Show users nick name | End
    ==========================================
    */
    /*
    ==========================================
        Show users nick email | Start
    ==========================================
    */
    public function ays_generate_user_email_method(){

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $unique_id;

        $user_last_email_html = "";
        if(is_user_logged_in()){
            $user_last_email_html = $this->ays_generate_users_html('email');
        }
        return str_replace(array("\r\n", "\n", "\r"), "\n", $user_last_email_html);
    }
    /*
    ==========================================
        Show users nick email | End
    ==========================================
    */
    /*
    ==========================================
        Show users nick email | Start
    ==========================================
    */
    public function ays_generate_user_wordpress_roles_method(){

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $unique_id;

        $user_last_email_html = "";
        if(is_user_logged_in()){
            $user_last_email_html = $this->ays_generate_users_html('wordpress_roles');
        }
        return str_replace(array("\r\n", "\n", "\r"), "\n", $user_last_email_html);
    }
    /*
    ==========================================
        Show users nick email | End
    ==========================================
    */

    /*
    ==========================================
        Passed users count | Start
    ==========================================
    */
    public function ays_generate_passed_users_count_method( $attr ){

        $id = (isset($attr['id']) && $attr['id'] != '') ? absint( sanitize_text_field($attr['id']) ) : null;
        $this->default_texts = Survey_Maker_Data::ays_set_default_texts( $this->plugin_name, array() );

        if (is_null($id) || $id == 0 ) {
            $passed_users_count_html = "<p class='wrong_shortcode_text' style='color:red;'>" . $this->default_texts['wrongShortcode'] . "</p>";
            return str_replace(array("\r\n", "\n", "\r"), "\n", $passed_users_count_html);
        }

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $id . "-" . $unique_id;


        $passed_users_count_html = $this->ays_survey_passed_users_count_html( $id );
        return str_replace(array("\r\n", "\n", "\r"), "\n", $passed_users_count_html);
    }
    
    public function ays_survey_passed_users_count_html( $id ){

        $results = Survey_Maker_Data::get_survey_results_count_by_id($id);

        $content_html = array();

        if($results === null){
            $content_html = "<p style='text-align: center;font-style:italic;'>" . __( "There are no results yet.", "survey-maker" ) . "</p>";
            return $content_html;
        }

        $passed_users_count = (isset( $results['res_count'] ) && $results['res_count'] != '') ? sanitize_text_field( $results['res_count'] ) : 0;

        $content_html[] = "<span class='". $this->html_name_prefix ."passed-users-count-box' id='". $this->html_name_prefix ."passed-users-count-box-". $this->unique_id_in_class ."' data-id='". $this->unique_id ."'>";
            $content_html[] = $passed_users_count;
        $content_html[] = "</span>";

        $content_html = implode( '' , $content_html);

        return $content_html;
    }
    /*
    ==========================================
        Passed users count | End
    ==========================================
    */

    /*
    ==========================================
        Show Survey title | Start
    ==========================================
    */
    public function ays_generate_title_method( $attr ){

        $id = (isset($attr['id']) && $attr['id'] != '') ? absint( sanitize_text_field($attr['id']) ) : null;
        $this->default_texts = Survey_Maker_Data::ays_set_default_texts( $this->plugin_name, array() );

        if (is_null($id) || $id == 0 ) {
            $show_survey_title_html = "<p class='wrong_shortcode_text' style='color:red;'>" . $this->default_texts['wrongShortcode'] . "</p>";
            return str_replace(array("\r\n", "\n", "\r"), "\n", $show_survey_title_html);
        }

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $id . "-" . $unique_id;


        $show_survey_title_html = $this->ays_survey_title_html( $id );
        return str_replace(array("\r\n", "\n", "\r"), "\n", $show_survey_title_html);
    }
    
    public function ays_survey_title_html( $id ){

        $results = $this->get_curent_survey_title($id);

        $content_html = array();

        if($results === null){
            $content_html = "<p style='text-align: center;font-style:italic;'>" . __( "There are no results yet.", "survey-maker" ) . "</p>";
            return $content_html;
        }

        $content_html[] = "<span class='". $this->html_name_prefix ."title-box' id='". $this->html_name_prefix ."title-box-". $this->unique_id_in_class ."' data-id='". $this->unique_id ."'>";
            $content_html[] = $results;
        $content_html[] = "</span>";

        $content_html = implode( '' , $content_html);

        return $content_html;
    }
    /*
    ==========================================
        Show Survey title | End
    ==========================================
    */

    /*
    ==========================================
        Show survey category title | Start
    ==========================================
    */
    public function ays_generate_category_title_method( $attr ){

        $id = (isset($attr['id']) && $attr['id'] != '') ? absint( sanitize_text_field($attr['id']) ) : null;
        $this->default_texts = Survey_Maker_Data::ays_set_default_texts( $this->plugin_name, array() );

        if (is_null($id) || $id == 0 ) {
            $survey_category_title_html = "<p class='wrong_shortcode_text' style='color:red;'>" . esc_html( $this->default_texts['wrongShortcode'] ) . "</p>";
            return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_category_title_html);
        }

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $id . "-" . $unique_id;

        $survey_category_title_html = $this->ays_survey_category_title_html( $id );
        return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_category_title_html);
    }

    public function ays_survey_category_title_html( $id ){

        $results = $this->get_current_survey_category_title( $id );

        if ( $results === '' ) {
            return '';
        }

        $html  = '<span class="' . esc_attr( $this->html_name_prefix . 'category-title-box' ) . '"';
        $html .= ' id="' . esc_attr( $this->html_name_prefix . 'category-title-box-' . $this->unique_id_in_class ) . '"';
        $html .= ' data-id="' . esc_attr( $this->unique_id ) . '">';
        $html .= esc_html( $results );
        $html .= '</span>';

        return $html;
    }

    public function get_current_survey_category_title( $id ){

        $survey = Survey_Maker_Data::get_survey_by_id( $id );

        if ( empty( $survey ) || empty( $survey->category_ids ) || $survey->status === 'trashed' ) {
            return '';
        }

        // A survey can belong to several categories.
        $category_ids = array_filter( array_map( 'absint', explode( ',', $survey->category_ids ) ) );
        $category_titles = array();

        foreach ( $category_ids as $category_id ) {
            $category = Survey_Maker_Data::get_survey_category_by_id( $category_id );

            if ( ! empty( $category ) && $category->title != '' ) {
                $category_titles[] = sanitize_text_field( stripslashes( $category->title ) );
            }
        }

        return implode( ', ', $category_titles );
    }
    /*
    ==========================================
        Show survey category title | End
    ==========================================
    */

    /*
    ==========================================
        Show survey category description | Start
    ==========================================
    */
    public function ays_generate_category_description_method( $attr ){

        $id = (isset($attr['id']) && $attr['id'] != '') ? absint( sanitize_text_field($attr['id']) ) : null;
        $this->default_texts = Survey_Maker_Data::ays_set_default_texts( $this->plugin_name, array() );

        if (is_null($id) || $id == 0 ) {
            $survey_category_description_html = "<p class='wrong_shortcode_text' style='color:red;'>" . esc_html( $this->default_texts['wrongShortcode'] ) . "</p>";
            return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_category_description_html);
        }

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $id . "-" . $unique_id;

        $survey_category_description_html = $this->ays_survey_category_description_html( $id );
        return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_category_description_html);
    }

    public function ays_survey_category_description_html( $id ){

        $results = $this->get_current_survey_category_description( $id );

        if ( empty( $results ) ) {
            return '';
        }

        $html  = '<div class="' . esc_attr( $this->html_name_prefix . 'category-description-box' ) . '"';
        $html .= ' id="' . esc_attr( $this->html_name_prefix . 'category-description-box-' . $this->unique_id_in_class ) . '"';
        $html .= ' data-id="' . esc_attr( $this->unique_id ) . '">';
        foreach ( $results as $description ) {
            $html .= '<div class="' . esc_attr( $this->html_name_prefix . 'category-description-item' ) . '">' . $description . '</div>';
        }
        $html .= '</div>';

        return $html;
    }

    public function get_current_survey_category_description( $id ){

        $survey = Survey_Maker_Data::get_survey_by_id( $id );

        if ( empty( $survey ) || empty( $survey->category_ids ) || $survey->status === 'trashed' ) {
            return array();
        }

        $allowed_html = Survey_Maker_Data::ays_survey_custom_allowed_html();

        // A survey can belong to several categories.
        $category_ids = array_filter( array_map( 'absint', explode( ',', $survey->category_ids ) ) );
        $category_descriptions = array();

        foreach ( $category_ids as $category_id ) {
            $category = Survey_Maker_Data::get_survey_category_by_id( $category_id );

            if ( empty( $category ) || ( isset( $category->status ) && $category->status === 'trashed' ) ) {
                continue;
            }

            $description = isset( $category->description ) ? trim( stripslashes( $category->description ) ) : '';
            if ( $description === '' ) {
                continue;
            }

            // Shortcodes inside the description are not run, so the shortcode can not call itself.
            $category_descriptions[] = wp_kses( wpautop( $description ), $allowed_html );
        }

        return $category_descriptions;
    }
    /*
    ==========================================
        Show survey category description | End
    ==========================================
    */

    /*
    ==========================================
        Survey show creation date | Start
    ==========================================
    */
    public function ays_generate_creation_date_method( $attr ){

        $id = (isset($attr['id']) && $attr['id'] != '') ? absint( sanitize_text_field($attr['id']) ) : null;
        $this->default_texts = Survey_Maker_Data::ays_set_default_texts( $this->plugin_name, array() );

        if (is_null($id) || $id == 0 ) {
            $surve_creation_date_html = "<p class='wrong_shortcode_text' style='color:red;'>" . $this->default_texts['wrongShortcode'] . "</p>";
            return str_replace(array("\r\n", "\n", "\r"), "\n", $surve_creation_date_html);
        }

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $id . "-" . $unique_id;


        $surve_creation_date_html = $this->ays_survey_creation_date_html( $id );
        return str_replace(array("\r\n", "\n", "\r"), "\n", $surve_creation_date_html);
    }
    
    public function ays_survey_creation_date_html( $id ){

        $results = $this->get_curent_survey_creation_date($id);

        $content_html = array();

        if($results === null){
            $content_html = "<p style='text-align: center;font-style:italic;'>" . __( "There are no results yet.", "survey-maker" ) . "</p>";
            return $content_html;
        }

        $content_html[] = "<span class='". $this->html_name_prefix ."creation-date-box' id='". $this->html_name_prefix ."creation-date-box-". $this->unique_id_in_class ."' data-id='". $this->unique_id ."'>";
            $content_html[] = $results;
        $content_html[] = "</span>";

        $content_html = implode( '' , $content_html);

        return $content_html;
    }
    /*
    ==========================================
        Survey show creation date | End
    ==========================================
    */

    /*
    ==========================================
        Survey show modified date | Start
    ==========================================
    */
    public function ays_generate_modified_date_method( $attr ){

        $id = (isset($attr['id']) && $attr['id'] != '') ? absint( sanitize_text_field($attr['id']) ) : null;
        $this->default_texts = Survey_Maker_Data::ays_set_default_texts( $this->plugin_name, array() );

        if (is_null($id) || $id == 0 ) {
            $survey_modified_date_html = "<p class='wrong_shortcode_text' style='color:red;'>" . esc_html( $this->default_texts['wrongShortcode'] ) . "</p>";
            return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_modified_date_html);
        }

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $id . "-" . $unique_id;

        $survey_modified_date_html = $this->ays_survey_modified_date_html( $id );
        return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_modified_date_html);
    }

    public function ays_survey_modified_date_html( $id ){

        $results = $this->get_curent_survey_modified_date( $id );

        if ( is_null( $results ) ) {
            return '';
        }

        $html  = '<span class="' . esc_attr( $this->html_name_prefix . 'modified-date-box' ) . '"';
        $html .= ' id="' . esc_attr( $this->html_name_prefix . 'modified-date-box-' . $this->unique_id_in_class ) . '"';
        $html .= ' data-id="' . esc_attr( $this->unique_id ) . '">';
        $html .= esc_html( $results );
        $html .= '</span>';

        return $html;
    }
    /*
    ==========================================
        Survey show modified date | End
    ==========================================
    */

    /*
    ==========================================
        Survey show last submission date | Start
    ==========================================
    */
    public function ays_generate_last_submission_date_method( $attr ){

        $id = (isset($attr['id']) && $attr['id'] != '') ? absint( sanitize_text_field($attr['id']) ) : null;
        $this->default_texts = Survey_Maker_Data::ays_set_default_texts( $this->plugin_name, array() );

        if (is_null($id) || $id == 0 ) {
            $survey_last_submission_date_html = "<p class='wrong_shortcode_text' style='color:red;'>" . esc_html( $this->default_texts['wrongShortcode'] ) . "</p>";
            return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_last_submission_date_html);
        }

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $id . "-" . $unique_id;

        $survey_last_submission_date_html = $this->ays_survey_last_submission_date_html( $id );
        return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_last_submission_date_html);
    }

    public function ays_survey_last_submission_date_html( $id ){

        $results = $this->get_current_survey_last_submission_date( $id );

        if ( is_null( $results ) ) {
            return '';
        }

        $html  = '<span class="' . esc_attr( $this->html_name_prefix . 'last-submission-date-box' ) . '"';
        $html .= ' id="' . esc_attr( $this->html_name_prefix . 'last-submission-date-box-' . $this->unique_id_in_class ) . '"';
        $html .= ' data-id="' . esc_attr( $this->unique_id ) . '">';
        $html .= esc_html( $results );
        $html .= '</span>';

        return $html;
    }

    public function get_current_survey_last_submission_date( $id ){
        global $wpdb;

        $surveys_table     = esc_sql( $wpdb->prefix . SURVEY_MAKER_DB_PREFIX . "surveys" );
        $submissions_table = esc_sql( $wpdb->prefix . SURVEY_MAKER_DB_PREFIX . "submissions" );

        $id = absint( $id );
        if ( $id == 0 ) {
            return null;
        }

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Custom plugin table; the table name is built from $wpdb->prefix and escaped with esc_sql().
        $survey_exists = $wpdb->get_var( $wpdb->prepare( "SELECT `id` FROM `{$surveys_table}` WHERE `id` = %d AND `status` != 'trashed'", $id ) );
        if ( is_null( $survey_exists ) ) {
            return null;
        }

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Custom plugin table; the table name is built from $wpdb->prefix and escaped with esc_sql().
        $results = $wpdb->get_var( $wpdb->prepare( "SELECT MAX(`submission_date`) FROM `{$submissions_table}` WHERE `survey_id` = %d AND `status` != 'trashed'", $id ) );

        if ( is_null( $results ) || $results == "" || strpos( $results, '1000-01-01' ) === 0 || strpos( $results, '0000-00-00' ) === 0 ) {
            return null;
        }

        $timestamp = strtotime( $results );
        if ( $timestamp === false ) {
            return null;
        }

        return date_i18n( get_option( 'date_format' ), $timestamp );
    }
    /*
    ==========================================
        Survey show last submission date | End
    ==========================================
    */

    /*
    ==========================================
        Survey show sections count | Start
    ==========================================
    */
    public function ays_generate_sections_count_method( $attr ){

        $id = (isset($attr['id']) && $attr['id'] != '') ? absint( sanitize_text_field($attr['id']) ) : null;
        $this->default_texts = Survey_Maker_Data::ays_set_default_texts( $this->plugin_name, array() );

        if (is_null($id) || $id == 0 ) {
            $survey_sections_count_html = "<p class='wrong_shortcode_text' style='color:red;'>" . $this->default_texts['wrongShortcode'] . "</p>";
            return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_sections_count_html);
        }

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $id . "-" . $unique_id;


        $survey_sections_count_html = $this->ays_survey_questions_sections_count_html( $id , 'sections' );
        return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_sections_count_html);
    }
    /*
    ==========================================
        Survey show sections count | End
    ==========================================
    */

    /*
    ==========================================
        Survey show questions count | Start
    ==========================================
    */
    public function ays_generate_questions_count_method( $attr ){

        $id = (isset($attr['id']) && $attr['id'] != '') ? absint( sanitize_text_field($attr['id']) ) : null;
        $this->default_texts = Survey_Maker_Data::ays_set_default_texts( $this->plugin_name, array() );

        if (is_null($id) || $id == 0 ) {
            $survey_questions_count_html = "<p class='wrong_shortcode_text' style='color:red;'>" . $this->default_texts['wrongShortcode'] . "</p>";
            return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_questions_count_html);
        }

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $id . "-" . $unique_id;


        $survey_questions_count_html = $this->ays_survey_questions_sections_count_html( $id , 'questions' );
        return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_questions_count_html);
    }
    /*
    ==========================================
        Survey show questions count | End
    ==========================================
    */

    public function ays_generate_users_html($arg){

        $results = $this->get_user_profile_data();

        $content_html = array();
        
        if( is_null( $results ) || $results == 0 ){
            $content_html = "";
            return $content_html;
        }

        $user_info = (isset( $results['user_'.$arg.'_name'] ) && $results['user_'.$arg.'_name']  != "") ? sanitize_text_field( $results['user_'.$arg.'_name'] ) : '';

        $content_html[] = "<span class='ays-survey-user-".$arg."-name' id='ays-survey-user-".$arg."-name-". $this->unique_id_in_class ."' data-id='". $this->unique_id ."'>";
            $content_html[] = $user_info;
        $content_html[] = "</span>";

        $content_html = implode( '' , $content_html);

        return $content_html;
    }

	public function get_user_profile_data(){

        $user_first_name = '';
        $user_last_name  = '';
        $user_nickname   = '';

        $user_id = get_current_user_id();
        if($user_id != 0){
            $usermeta = get_user_meta( $user_id );
            if($usermeta !== null){
                $user_first_name = (isset($usermeta['first_name'][0]) && sanitize_text_field( $usermeta['first_name'][0] != '') ) ? sanitize_text_field( $usermeta['first_name'][0] ) : '';
                $user_last_name  = (isset($usermeta['last_name'][0]) && sanitize_text_field( $usermeta['last_name'][0] != '') ) ? sanitize_text_field( $usermeta['last_name'][0] ) : '';
                $user_nickname   = (isset($usermeta['nickname'][0]) && sanitize_text_field( $usermeta['nickname'][0] != '') ) ? sanitize_text_field( $usermeta['nickname'][0] ) : '';
            }

            $current_user_data = get_userdata( $user_id );
            if ( ! is_null( $current_user_data ) && $current_user_data ) {
                $user_display_name = ( isset( $current_user_data->data->display_name ) && $current_user_data->data->display_name != '' ) ? sanitize_text_field( $current_user_data->data->display_name ) : "";
                $user_email = ( isset( $current_user_data->data->user_email ) && $current_user_data->data->user_email != '' ) ? sanitize_text_field( $current_user_data->data->user_email ) : "";
                $user_wordpress_roles = ( isset( $current_user_data->roles ) && ! empty( $current_user_data->roles ) ) ? $current_user_data->roles : "";
                if ( !empty( $user_wordpress_roles ) && $user_wordpress_roles != "" ) {
                    if ( is_array( $user_wordpress_roles ) ) {
                        $user_wordpress_roles = implode(",", $user_wordpress_roles);
                    }
                }
            }
        }

        $message_data = array(
            'user_first_name'      => $user_first_name,
            'user_last_name'       => $user_last_name,
            'user_nick_name'       => $user_nickname,
            'user_display_name'    => $user_display_name,
            'user_email_name'      => $user_email,
            'user_wordpress_roles_name' => $user_wordpress_roles,
        );
		
        return $message_data;
    }

    public function get_curent_survey_creation_date( $id ){
        global $wpdb;

        $surveys_table = esc_sql( $wpdb->prefix . "ayssurvey_surveys" );

        if (is_null($id) || $id == 0 ) {
            return null;
        }

        $id = absint( $id );

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Custom plugin table; the table name is built from $wpdb->prefix and escaped with esc_sql().
        $results = $wpdb->get_var( $wpdb->prepare( "SELECT DATE(`date_created`) FROM `{$surveys_table}` WHERE `id` = %d", $id ) );
        if ( is_null( $results ) || $results == "" ) {
            $results = null;
        }

        return sanitize_text_field( $results );
    }

    public function get_curent_survey_modified_date( $id ){
        global $wpdb;

        $surveys_table = esc_sql( $wpdb->prefix . SURVEY_MAKER_DB_PREFIX . "surveys" );

        if ( is_null( $id ) || $id == 0 ) {
            return null;
        }

        $id = absint( $id );

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Custom plugin table; the table name is built from $wpdb->prefix and escaped with esc_sql().
        $results = $wpdb->get_var( $wpdb->prepare( "SELECT `date_modified` FROM `{$surveys_table}` WHERE `id` = %d AND `status` != 'trashed'", $id ) );

        if ( is_null( $results ) || $results == "" || strpos( $results, '1000-01-01' ) === 0 || strpos( $results, '0000-00-00' ) === 0 ) {
            return null;
        }

        $timestamp = strtotime( $results );
        if ( $timestamp === false ) {
            return null;
        }

        return date_i18n( get_option( 'date_format' ), $timestamp );
    }

    public function get_curent_survey_title( $id ){
        global $wpdb;

        $surveys_table = esc_sql( $wpdb->prefix . "ayssurvey_surveys" );

        if (is_null($id) || $id == 0 ) {
            return null;
        }

        $id = absint( $id );

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Custom plugin table; the table name is built from $wpdb->prefix and escaped with esc_sql().
        $results = $wpdb->get_var( $wpdb->prepare( "SELECT title FROM `{$surveys_table}` WHERE `id` = %d", $id ) );
        if ( is_null( $results ) || $results == "" ) {
            $results = null;
        }

        return sanitize_text_field( $results );
    }

    public function ays_survey_questions_sections_count_html( $id , $detect ){
        $detector = "get_survey_".$detect."_count";
        $results = Survey_Maker_Data::$detector($id);

        $content_html = array();

        if($results === null || $results === 0){
            $content_html = "";
            return $content_html;
        }

        $content_html[] = "<span class='". $this->html_name_prefix.$detect."-count-box' id='". $this->html_name_prefix.$detect."-count-box-". $this->unique_id_in_class ."' data-id='". $this->unique_id ."'>";
            $content_html[] = $results;
        $content_html[] = "</span>";

        $content_html = implode( '' , $content_html);

        return $content_html;
    }

    /*
    ==========================================
        Show users lastname | Start
    ==========================================
    */
    public function ays_generate_categories_count_method(){

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $unique_id;

        $categories_count_html = "";
        $categories_count_html = $this->ays_survey_categories_count_html();

        return str_replace(array("\r\n", "\n", "\r"), "\n", $categories_count_html);
    }

    public function ays_survey_categories_count_html(){

        $results = $this->ays_survey_get_categories_count();
        $content_html = array();

        if( is_null($results) || $results == 0){
            $content_html = "<p style='text-align: center;font-style:italic;'>" . __( "There are no results yet.", "survey-maker" ) . "</p>";
            return $content_html;
        }

        $results_count = (isset( $results ) && $results != '') ? sanitize_text_field( $results ) : 0;

        if ( $results_count == 0 ) {
            $content_html = "";
            return $content_html;
        }

        $content_html[] = "<span class='". $this->html_name_prefix ."categories-count' id='". $this->html_name_prefix ."categories-". $this->unique_id_in_class ."' data-id='". $this->unique_id ."'>";
            $content_html[] = $results_count;
        $content_html[] = "</span>";

        $content_html = implode( '' , $content_html);

        return $content_html;
    }

    public static function ays_survey_get_categories_count(){
        global $wpdb;
        $surveys_category_table = esc_sql( $wpdb->prefix . "ayssurvey_survey_categories" );

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Custom plugin table; the table name is built from $wpdb->prefix and escaped with esc_sql().
        $res = $wpdb->get_var( "SELECT count(*) as res_count FROM {$surveys_category_table}" );

        return $res;
    }
        /*
    ==========================================
        Show users lastname | End
    ==========================================
    */

    /*
    ==========================================
        Show all questions count | Start
    ==========================================
    */
    public function ays_generate_all_questions_count_method(){

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $unique_id;

        $all_questions_count_html = $this->ays_survey_all_questions_count_html();

        return str_replace(array("\r\n", "\n", "\r"), "\n", $all_questions_count_html);
    }

    public function ays_survey_all_questions_count_html(){

        $results_count = $this->ays_survey_get_all_questions_count();

        if ( $results_count == 0 ) {
            return "<p style='text-align: center;font-style:italic;'>" . esc_html__( "There are no results yet.", "survey-maker" ) . "</p>";
        }

        $html  = '<span class="' . esc_attr( $this->html_name_prefix . 'all-questions-count' ) . '"';
        $html .= ' id="' . esc_attr( $this->html_name_prefix . 'all-questions-count-' . $this->unique_id_in_class ) . '"';
        $html .= ' data-id="' . esc_attr( $this->unique_id ) . '">';
        $html .= absint( $results_count );
        $html .= '</span>';

        return $html;
    }

    public static function ays_survey_get_all_questions_count(){
        global $wpdb;

        $surveys_table   = esc_sql( $wpdb->prefix . SURVEY_MAKER_DB_PREFIX . "surveys" );
        $questions_table = esc_sql( $wpdb->prefix . SURVEY_MAKER_DB_PREFIX . "questions" );

        // Only the questions of published surveys are counted. Questions of trashed surveys stay in the questions table.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Custom plugin table; the table name is built from $wpdb->prefix and escaped with esc_sql().
        $surveys_question_ids = $wpdb->get_col( "SELECT `question_ids` FROM `{$surveys_table}` WHERE `status` = 'published'" );

        $question_ids = array();
        foreach ( $surveys_question_ids as $survey_question_ids ) {
            foreach ( wp_parse_id_list( $survey_question_ids ) as $question_id ) {
                if ( $question_id > 0 ) {
                    $question_ids[ $question_id ] = $question_id;
                }
            }
        }

        if ( empty( $question_ids ) ) {
            return 0;
        }

        // Skip IDs whose question rows do not exist anymore.
        $question_ids_sql = implode( ',', array_map( 'absint', $question_ids ) );
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Custom plugin table; the ID list is sanitized with absint().
        $count = $wpdb->get_var( "SELECT COUNT(*) FROM `{$questions_table}` WHERE `id` IN ({$question_ids_sql})" );

        return absint( $count );
    }
    /*
    ==========================================
        Show all questions count | End
    ==========================================
    */

    /*
    ==========================================
    Show current survey author | Start
    ==========================================
    */

    public function ays_generate_current_author_method( $attr ) {

        $id = (isset($attr['id']) && $attr['id'] != '') ? absint( sanitize_text_field($attr['id']) ) : null;

        if (is_null($id) || $id == 0 ) {
            $survey_author = "";
            return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_author);
        }

        $unique_id = uniqid();
        $this->unique_id = $unique_id;
        $this->unique_id_in_class = $unique_id;

        $survey_author = "";
        if(is_user_logged_in()){
            $survey_author = $this->ays_generate_current_survey_author_html( $id );
        }
        return str_replace(array("\r\n", "\n", "\r"), "\n", $survey_author);
    }

    public function ays_generate_current_survey_author_html( $id ) {

        if ( empty( $id ) || ! is_numeric( $id ) ) {
            return '';
        }

        $results = Survey_Maker_Data::get_survey_author_id( $id );

        if ( empty( $results ) || ! isset( $results->author_id ) || empty( $results->author_id ) ) {
            return '';
        }

        $current_survey_user_data = get_userdata( $results->author_id );

        if ( ! $current_survey_user_data ) {
            return '';
        }

        $survey_author = '';

        if ( ! empty( $current_survey_user_data->display_name ) ) {
            $survey_author = sanitize_text_field( $current_survey_user_data->display_name );
        }

        $html  = '<span class="' . esc_attr( $this->html_name_prefix . 'current-survey-author' ) . '"';
        $html .= ' id="' . esc_attr( $this->html_name_prefix . 'current-survey-author-' . $this->unique_id_in_class ) . '"';
        $html .= ' data-id="' . esc_attr( $this->unique_id ) . '">';
        $html .= esc_html( $survey_author );
        $html .= '</span>';

        return $html;
    }    

    /*
    ==========================================
        Show current survey author | End
    ==========================================
    */
}
