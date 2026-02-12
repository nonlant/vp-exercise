<?php

if(!function_exists('clean_email')) {
    function clean_email($email)
    {
        $clean_email = trim(strtolower(urldecode($email)));

        if(str_starts_with($clean_email, '%') && str_ends_with($clean_email, '%')) {
            $clean_email = substr($clean_email, 1, -1);
        }

        if(!filter_var($clean_email, FILTER_VALIDATE_EMAIL)) {
            $clean_email = null;
        }

        return $clean_email;
    }
}


if(!function_exists('clean_phone')) {
    function clean_phone($phone)
    {
        $clean_phone = null;
        if(!empty($phone)) {
            // see if there is an extension
            $x_pos = stripos($phone, 'x');
            if($x_pos !== false) {
                $phone = substr($phone, 0, $x_pos);
            }
            $clean_phone = preg_replace('/[^0-9]/', '', $phone);
            if(strlen($clean_phone) == 11 && substr($clean_phone, 0, 1) == 1) {
                $clean_phone = substr($clean_phone, 1);
            }

            if(strlen($clean_phone) < 7) {
                $clean_phone = null;
            }

            if(stripos($phone, '123456') !== false) {
                $clean_phone = null;
            }

            // check if all digits are the same
            if(preg_match('/^(.)\1*$/u', $clean_phone)) {
                $clean_phone = null;
            }
        }

        return $clean_phone;
    }
}
