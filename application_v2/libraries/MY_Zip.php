<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
class MY_Zip extends CI_Zip{

    public function __construct(){
        parent::__construct();
    }

    // --------------------------------------------------------------------

    /**
     * Read the contents of a file and add it to the zip
     *
     * @access  public
     * @return  bool
     */
    function read_file($path, $file_name = FALSE)
    {
        if ( ! file_exists($path))
        {
            return FALSE;
        }

        if (FALSE !== ($data = @file_get_contents($path)))
        {
            $name = str_replace("\\", "/", $path);
            $name = preg_replace("|.*/(.+)|", "\\1", $name);

            if ($file_name)
            {
                $extn = end(explode('.', $name));
                $name = $file_name.'.'.$extn;
            }

            $this->add_data($name, $data);
            return TRUE;
        }
        return FALSE;
    }

    // --------------------------------------------------------------------

}

/* End of file MY_Zip.php */
/* Location: ./application/libraries/MY_Zip.php */