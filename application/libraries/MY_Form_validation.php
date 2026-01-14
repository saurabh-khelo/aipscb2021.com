<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
class MY_Form_validation extends CI_Form_validation{

    /* ================================================================================ */

    private $_custom_field_errors = array();

    /* ================================================================================ */

    public function __construct(){
        parent::__construct();
    }

    /* ================================================================================ */

    public function set_rules($field, $label = '', $rules = '', $message = ''){
        $rules = parent::set_rules($field, $label, $rules);
        if (!empty($message)) {
            $this->_custom_field_errors[$field] = $message;
        }
        return $rules;
    }

    /* ================================================================================ */

    public function _execute($row, $rules, $postdata = NULL, $cycles = 0){
        /*Execute the parent method from CI_Form_validation.*/
        parent::_execute($row, $rules, $postdata, $cycles);

        /*Override any error messages for the current field.*/
        if (isset($this->_error_array[$row['field']]) && isset($this->_custom_field_errors[$row['field']])){
            $message = str_replace(
                '%s',
                !empty($row['label']) ? $row['label'] : $row['field'],
                $this->_custom_field_errors[$row['field']]
            );
            $this->_error_array[$row['field']] = $message;
            $this->_field_data[$row['field']]['error'] = $message;
        }
    }

    /* ================================================================================ */

    public function _MYFv_set_message($field='',$value='') {
        $CI =& get_instance();
        $alias = $CI->load->is_loaded('form_validation');
        if (!$alias) {
            $alias = 'form_validation';
        }
        $CI->$alias->set_message($field, $value);
    }

    /* ================================================================================ */

    /**
     * @see  https://stackoverflow.com/questions/19271381/correctly-determine-if-date-string-is-a-valid-date-in-that-format
     * @see  http://us3.php.net/manual/en/function.checkdate.php#113205
     */

    public function valid_dob($str,$format) {
        $DateTime = DateTime::createFromFormat($format, $str);
        $bool = $DateTime!==false;

        if ($bool) {
            return true;
        }

        $this->_MYFv_set_message('valid_dob','Incorrect %s');
        return false;
    }

    /* ================================================================================ */

    public function chk_awrd_and_crtf_year_range($year='',$case='') {
        if ($case=='add_c') {
        } else if ($case=='add_a') {
        } else if ($case=='edit_c') {
            $post_key = 'edit_crtf';
            $field_pk = 'certificate_id';
            $field_year = 'certificate_year';
            $table = 'user_certificate_section';
        } else if ($case=='edit_a') {
            $post_key = 'edit_awrd_id';
            $field_pk = 'award_id';
            $field_year = 'award_year';
            $table = 'user_award_section';
        }

        $current_year = (int)date('Y');
        $recived_year = (int)$year;
        $minimum_year = 1950;

        if (isset($post_key) && isset($_POST[$post_key])) {
            $primary_key = ( (int) $_POST[$post_key] );

            $CI =& get_instance();

            $CI->db->where(array($field_pk => $primary_key, $field_year => $recived_year));
            $same_year = $CI->db->select('1',false)->get($table,1);
            if ($same_year->num_rows() == 1) {
                return true;
            }
        }

        $bool = (($current_year>=$recived_year) && ($recived_year>=$minimum_year));

        if ($bool) {
            return true;
        }

        $this->_MYFv_set_message('chk_awrd_and_crtf_year_range',"%s must be from ".$minimum_year." to ".$current_year);
        return false;
    }

    /* -------------------------------------------------------------------- */

    public function valid_date($str)
    {
        $boolean = false;
        if (preg_match("/^((20)[0-9]{2})\-([1-9]|0[1-9]|1[012])\-([1-9]|0[1-9]|[1-2][0-9]|3[01])$/", $str)) {
            list($yyyy,$mm,$dd) = explode("-", $str);
            if (is_numeric($yyyy) && is_numeric($mm) && is_numeric($dd) && checkdate($mm, $dd, $yyyy)) {
                $boolean = true;
            }
        }
        if ($boolean) {
            return true;
        }
        $this->_MYFv_set_message('valid_date', 'Invalid Date');
        return false;
    }

    /* -------------------------------------------------------------------- */

    public function valid_date_with_allowBlank($str)
    {
        $boolean = false;
        if (preg_match("/^((20)[0-9]{2})\-([1-9]|0[1-9]|1[012])\-([1-9]|0[1-9]|[1-2][0-9]|3[01])$/", $str)) {
            list($yyyy,$mm,$dd) = explode("-", $str);
            if (is_numeric($yyyy) && is_numeric($mm) && is_numeric($dd) && checkdate($mm, $dd, $yyyy)) {
                $boolean = true;
            }
        }
        if ($boolean) {
            return true;
        }
        $this->_MYFv_set_message('valid_date_with_allowBlank', 'Invalid Date');
        return false;
    }

    /* -------------------------------------------------------------------- */

    public function valid_date_format($str)
    {
        $boolean = false;
        if (preg_match("/^((19|20)[0-9]{2})\-([1-9]|0[1-9]|1[012])\-([1-9]|0[1-9]|[1-2][0-9]|3[01])$/", $str)) {
            list($yyyy,$mm,$dd) = explode("-", $str);
            if (is_numeric($yyyy) && is_numeric($mm) && is_numeric($dd) && checkdate($mm, $dd, $yyyy)) {
                $boolean = true;
            }
        }
        if ($boolean) {
            return true;
        }
        $this->_MYFv_set_message('valid_date_format', 'Invalid Date');
        return false;
    }

    /* -------------------------------------------------------------------- */

    /**
     * $_POST [ 'xyz' ] = 'Audi'
     *
     * set_rules( 'xyz', ' _is_in_array [ Rolls Royce | Audi | Mercedes | Ferrari ] ')
     *
     * in_array( 'Audi', array ( 'Rolls Royce', 'Audi', 'Mercedes', 'Ferrari' ) )
     */

    public function _is_in_array( $sent='',$string='')
    {
        $array = explode(':', $string);
        $boolean = (in_array($sent, $array));
        if ($boolean) {
            return true;
        }
        $this->_MYFv_set_message('_is_in_array',' %s field has incorrect values.');
        return false;
    }

    /* -------------------------------------------------------------------- */

    public function _greater_than_months($date,$settings)
    {
        list($format,$case,$current_year,$months) = explode(':', $settings);

        $months = (int)($months);

        $DateTimeBday = DateTime::createFromFormat($format, $date);

        if ($DateTimeBday === false) {
            $this->_MYFv_set_message('_greater_than_months',' Incorrect %s.');
            return false;
        }

        $DateTimeToday = DateTime::createFromFormat($format, date($format));

        if ($current_year == 'true') {
            if ($DateTimeBday->format('Y') > $DateTimeToday->format('Y')) {
                $this->_MYFv_set_message('_greater_than_months',' %s must be less than current year.');
                return false;
            }
        }

        $Diff = $DateTimeToday->diff($DateTimeBday);

        $calc_months = (($Diff->y * 12) + $Diff->m);

        if (($case == 'gt') && ($calc_months <= $months)) {
            $this->_MYFv_set_message('_greater_than_months',' %s must be greater than '.$months.' months.');
            return false;
        } else if (($case == 'lt') && ($calc_months > $months)) {
            $this->_MYFv_set_message('_greater_than_months',' %s must be less than '.$months.' months.');
            return false;
        } else if (($case == 'eq') && ($calc_months != $months)) {
            $this->_MYFv_set_message('_greater_than_months',' %s must be exact '.$months.' months.');
            return false;
        }

        return true;
    }

    /* -------------------------------------------------------------------- */
}
/* End of file MY_Form_validation.php */
/* Location: ./application/libraries/MY_Form_validation.php */