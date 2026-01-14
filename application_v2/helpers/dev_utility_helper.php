<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if ( ! function_exists('for_fcm_array_assoc_in_chunks'))
{
    /**
     * $x=array(1,2,3,4,5);$y=array();$z=2;$i=0;$j=0;foreach($x as $k=>$v){$y[$j][]=$v;$i++;if($z==$i){$i=0;$j++;}}print_r($y);
     * @param  array   $input
     * @param  integer $size
     * @param  string  $index_prefix
     * @return array
     */
    function for_fcm_array_assoc_in_chunks($input, $size, $index_prefix='')
    {
        $array1 = array();
        $array2 = array();

        $i = 0;
        $j = 0;

        foreach ($input as $k => $v)
        {
            $array1[$index_prefix.$j][] = $v->fcm_regid;
            $array2[$index_prefix.$j][] = $v->id;
            $i++;

            if ($size==$i)
            {
                $i = 0;
                $j++;
            }
        }

        return array(
            $array1,
            $array2
        );
    }
}

if ( ! function_exists('valid_image_url'))
{
    /**
     * Checks via get_headers(url)
     * if image (url) exists
     * 
     * Regular Expression must be improvised :)
     * 
     * @param  string $url
     * @return boolean
     */
    function valid_image_url($url='')
    {
        if ((strlen($url)>0) && (preg_match("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i",$url)))
        {
            $headers = @get_headers($url,1);

            if (
                ($headers) && 
                (isset($headers[0])) && 
                ($headers[0]==='HTTP/1.1 200 OK' || $headers[0]==='HTTP/1.0 200 OK') && 
                (isset($headers['Content-Type'])) && 
                (strlen($headers['Content-Type'])>0)
            )
            {
                /*
                 * image/png
                 * image/jpeg
                 * image/svg+xml
                 * image/jpeg
                 */
                $array = explode('/', $headers['Content-Type']);

                if (isset($array[0]) && $array[0]=='image')
                {
                    return true;
                }
            }
        }
        return false;
    }
}

if ( ! function_exists('valid_url'))
{
    /**
     * Checks via get_headers(url)
     * if url exists
     * 
     * Regular Expression must be improvised :)
     * 
     * @param  string $url
     * @return boolean
     */
    function valid_url($url='')
    {
        if ((strlen($url)>0) && (preg_match("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i",$url)))
        {
            $headers = @get_headers($url,1);

            if ($headers)
            {
                if (isset($headers[0]) && ($headers[0]==='HTTP/1.1 200 OK' || $headers[0]==='HTTP/1.0 200 OK'))
                {
                    return true;
                }
                else if (isset($headers[1]) && ($headers[1]==='HTTP/1.1 200 OK'))
                {
                    return true;
                }
            }
        }
        return false;
    }
}

if ( ! function_exists('htmlspecialchars_decode_for_d_table_print'))
{
    function htmlspecialchars_decode_for_d_table_print($value='')
    {
        $decoded = htmlspecialchars_decode($value);
        $escaped = str_replace('</p>',"</p>\n\r",$decoded);
        return $escaped;
    }
}

if ( ! function_exists('du_array_in_array'))
{
    function du_array_in_array($array=false,$in_array=array())
    {
        $bool = false;
        if (is_array($array) && count($array) > 0)
        {
            foreach ($array as $k => $v)
            {
                $bool = true;
                if ( ! (in_array($v, $in_array) || array_key_exists($v, $in_array)))
                {
                    $bool = false;
                    break;
                }
            }
        } else if (is_string($array) && strlen($array) > 0)
        {
            return (in_array($array, $in_array) || array_key_exists($array, $in_array));
        }
        return $bool;
    }
}
