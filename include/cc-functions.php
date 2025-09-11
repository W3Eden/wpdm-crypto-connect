<?php
/**
 * Version: 6|32
 */

//global $wpdm_message, $btnclass;


//use WPDM\__\Messages;
//use WPDM\Package\Package;


/**
 * Download contents as a file
 *
 * @param $filename
 * @param $content
 */


/**
 * @usage Create ZIP from given file list
 *
 * @param $files
 * @param $zipname
 *
 * @return bool|string
 */


/**
 * @usage Download Given File
 *
 * @param $filepath
 * @param $filename
 * @param int $speed
 * @param int $resume_support
 * @param array $extras
 */


/**
 * @param $id
 *
 * @usage Returns the user roles who has access to specified package
 * @return array|mixed
 */


/**
 * @usage Check if current user has access to package or category
 *
 * @param $id
 * @param string $type
 *
 * @return bool
 */

/**
 * @usage Verify Email Address
 *
 * @param $email
 *
 * @return bool
 */
//function wpdm_verify_email($email)
//{
//    $dns_verify = get_option('__wpdm_verify_dns', 0);
//    $blocked_domains = trim(get_option('__wpdm_blocked_domains', ''));
//    $blocked_domains = explode("\n", str_replace("\r", "", $blocked_domains));
//    $blocked_emails = trim(get_option('__wpdm_blocked_emails', ''));
//    $blocked_emails = explode("\n", str_replace("\r", "", $blocked_emails));
//
//    $eparts = explode("@", $email);
//    if (!isset($eparts[1])) {
//        return false;
//    }
//    $domain = $eparts[1];
//    $self = $_SERVER['HTTP_HOST'];
//    if (!is_email($email)) {
//        return false;
//    }
//    if (count($blocked_emails) > 0 && in_array($email, $blocked_emails)) {
//        return false;
//    }
//    if (count($blocked_domains) > 0 && in_array($domain, $blocked_domains) && $domain !== $self) {
//        return false;
//    }
//    if ($dns_verify && !checkdnsrr($domain, 'MX')) {
//        return false;
//    }
//
//    return true;
//}

/**
 * @usage Count files in a package
 *
 * @param $id
 *
 * @return int
 */


/**
 * @usage Calculate package size
 *
 * @param $id
 *
 * @return float|int|mixed|string
 */


/**
 * @usage Calculate file size
 *
 * @param $file
 *
 * @return float|int|mixed|string
 */


/**
 * Get post excerpt
 *
 * @param $post
 * @param int $length
 * @param bool $word_break
 * @param string $continue
 *
 * @return string
 */


/**
 * @param $file
 *
 * @return array|mixed
 */


/**
 * @usage Generate thumbnail dynamically
 *
 * @param $path
 * @param $size
 *
 * @return mixed
 */


/**
 * @usage Return Post Thumbail
 *
 * @param string $size
 * @param bool $echo
 * @param null $extra
 *
 * @return mixed|string|void
 */


/**
 * @usage Generate Thumnail for the given package
 *
 * @param $post
 * @param string $size
 * @param bool $echo
 * @param null $extra
 *
 * @return mixed|string|void
 */


/**
 * @usage Generate option fields
 *
 * @param $data
 *
 * @return mixed|string
 */

/**
 * @param $options
 *
 * @return string
 */


/**
 * @param $name
 * @param $options
 *
 * @return string
 */


/**
 * @usage Get All Custom Data of a Package
 *
 * @param $pid
 *
 * @return array
 */

/**
 * @usage Organize package data using all available variable
 *
 * @param $vars
 * @param string $template
 *
 * @return array
 */

/**
 * @usage Check if a package is locked or public
 *
 * @param $id
 *
 * @return bool
 */


/**
 * @usage Fetch link/page template and return generated html
 *
 * @param $template
 * @param $vars
 * @param string $type
 *
 * @return mixed|string|void
 */
//function FetchTemplate($template, $vars, $type = 'link')
//{
//    return WPDM()->package->fetchTemplate($template, $vars, $type);
//}

/**
 * @usage Fetch link/page template and return generated html
 *
 * @param $template
 * @param $vars
 * @param string $type
 *
 * @return mixed|string|void
 */
//function wpdm_fetch_template($template, $vars, $type = 'link')
//{
//    return WPDM()->package->fetchTemplate($template, $vars, $type);
//}

/**
 * @usage Callback function for [wpdm_login_form] short-code
 * @return string
 */
//function wpdm_loginform()
//{
//    return wpdm_login_form(array('redirect' => __::valueof($_SERVER, 'REQUEST_URI', ['validate' => 'escs'])));
//}


/**
 * @return bool
 */
//function wpdm_is_ajax()
//{
//    return __::is_ajax();
//}


/**
 * @usage Get Package Data By Package ID
 *
 * @param $ID
 *
 * @return bool|mixed|null|void|WP_Post
 */

/**
 * @usage Get download manager package data
 *
 * @param $ID
 * @param $meta
 *
 * @return mixed
 */

/**
 * @usage Show Login Form
 */


//function wpdm_registration_url()
//{
//    $id = get_option('__wpdm_register_url', 0);
//    if ($id > 0) {
//        $url = get_permalink($id);
//
//    } else {
//        $url = wp_registration_url();
//    }
//
//    return $url;
//}

//function wpdm_login_url($redirect = '')
//{
//    return WPDM()->user->login->url($redirect);
//}

//function wpdm_lostpassword_url()
//{
//    return WPDM()->user->login->lostPasswordURL();
//}

//function cc_logout_url($redirect = '')
//{
//    $logout_url = home_url("/?logout=" . wp_create_nonce(NONCE_KEY));
//    return $redirect != '' ? add_query_arg(array('redirect_to' => $redirect), $logout_url) : $logout_url;
//}

//function wpdm_rest_url($request)
//{
//    return get_rest_url(null, "wpdm/{$request}");
//}


/**
 * @usage Returns download manager template file path
 *
 * @param $file
 * @param string $tpldir
 *
 * @return string
 */
function cc_tpl_path($file, $tpldir = '', $fallback = '')
{
    return Template::locate($file, $tpldir, $fallback);
}

/**
 * @usage Returns download manager template file path
 *
 * @param $file
 * @param string $tpldir
 *
 * @return string
 */
function cc_admin_tpl_path($file, $tpldir = '', $fallback = '')
{
    $admin_tpl_paths = [
        '',
        get_stylesheet_directory() . '/download-manager/admin/',
        get_template_directory() . '/download-manager/admin/',
    ];
    if ($tpldir !== '') {
        $admin_tpl_paths[] = $tpldir;
    }

    $admin_tpl_paths[] = WPDM_BASE_DIR . "src/Admin/views/";

    if ($fallback !== '') {
        $admin_tpl_paths[] = $fallback;
    }

    $admin_tpl_paths = apply_filters("wpdm_admin_tpl_path", $admin_tpl_paths);
    $path = '';
    foreach ($admin_tpl_paths as $admin_tpl_path) {
        if (file_exists(realpath(trailingslashit($admin_tpl_path) . $file))) {
            $path = realpath(trailingslashit($admin_tpl_path) . $file);
            break;
        }
    }


    /*if ( file_exists( get_stylesheet_directory() . '/download-manager/admin/' . $file ) ) {
        $path = get_stylesheet_directory() . '/download-manager/admin/' . $file;
    } else if ( file_exists( get_template_directory() . '/download-manager/admin/' . $file ) ) {
        $path = get_template_directory() . '/download-manager/admin/' . $file;
    } else if ( $tpldir != '' && file_exists( $tpldir . '/' . $file ) ) {
        $path = $tpldir . '/' . $file;
    } else if ( $tpldir != '' && file_exists( get_template_directory() . '/download-manager/admin/' . $tpldir . '/' . $file ) ) {
        $path = get_template_directory() . '/download-manager/admin/' . $tpldir . '/' . $file;
    } else {
        $path = WPDM_BASE_DIR . "src/Admin/views/" . $file;
    }

    if ( $fallback != '' && ! file_exists( $path ) ) {
        $path = $fallback . $file;
    }*/


    return $path;

}

//function wpdm_user_space_limit($uid = null)
//{
//    global $current_user;
//    $global = get_option('__wpdm_author_space', 500);
//    $uid = $uid ? $uid : $current_user->ID;
//    $user = get_user_meta($uid, '__wpdm_space', true);
//    $space = $user > 0 ? $user : $global;
//
//    return $space;
//}

/**
 * Validate the given string is an url or not
 *
 * @param $url
 *
 * @return mixed|void
 */
function cc_is_url($url)
{
    return CC_Utils::is_url($url);
}

//function cc_total_downloads($uid = null, $pid = null)
//{
//    global $wpdb;
//
//    if ($uid > 0 && !$pid) {
//        $download_count = $wpdb->get_var("select sum(pm.meta_value) from {$wpdb->prefix}postmeta pm, {$wpdb->prefix}posts p where meta_key='__wpdm_download_count' and p.ID = pm.post_id and p.post_author = '{$uid}'");
//    } else if ($pid > 0 && !$uid) {
//        $download_count = $wpdb->get_var("select sum(pm.meta_value) from {$wpdb->prefix}postmeta where meta_key='__wpdm_download_count' and post_id = '{$pid}'");
//    } else if ($uid > 0 && $pid > 0) {
//        $download_count = $wpdb->get_var("select sum(pm.meta_value) from {$wpdb->prefix}postmeta pm, {$wpdb->prefix}posts p where meta_key='__wpdm_download_count' and p.ID = pm.post_id and p.post_author = '{$uid}' and pm.post_id = '{$pid}'");
//    } else {
//        $download_count = $wpdb->get_var("select sum(meta_value) from {$wpdb->prefix}postmeta where meta_key='__wpdm_download_count'");
//    }
//
//    return (int)$download_count;
//}

//function wpdm_total_views($uid = null)
//{
//    global $wpdb;
//    if (isset($uid) && $uid > 0) {
//        $download_count = $wpdb->get_var("select sum(pm.meta_value) from {$wpdb->prefix}postmeta pm, {$wpdb->prefix}posts p where meta_key='__wpdm_view_count' and p.ID = pm.post_id and p.post_author = '{$uid}'");
//    } else {
//        $download_count = $wpdb->get_var("select sum(meta_value) from {$wpdb->prefix}postmeta where meta_key='__wpdm_view_count'");
//    }
//
//    return $download_count;
//}

/**
 * Find if user is downloaded an item or not
 *
 * @param $pid
 * @param $uid
 *
 * @return bool
 */
function cc_is_user_downloaded($pid, $uid)
{
    global $wpdb;
    $uid = (int)$uid;
    $pid = (int)$pid;
    $ret = $wpdb->get_var("select uid from {$wpdb->prefix}ahm_download_stats where uid='$uid' and pid = '$pid'");
    if ($ret && $ret == $uid) {
        return true;
    }

    return false;
}


/**
 * @param $ip
 * @param $range
 *
 * @return bool
 */
function cc_ip_in_range($ip, $range)
{
    // Check IP range
    list($subnet, $bits) = explode('/', $range);
    // Convert subnet to binary string of $bits length
    $subnet = unpack('H*', inet_pton($subnet)); // Subnet in Hex
    foreach ($subnet as $i => $h) {
        $subnet[$i] = base_convert($h, 16, 2);
    } // Array of Binary
    $subnet = substr(implode('', $subnet), 0, $bits); // Subnet in Binary, only network bits

    // Convert remote IP to binary string of $bits length
    $ip = unpack('H*', inet_pton($ip)); // IP in Hex
    foreach ($ip as $i => $h) {
        $ip[$i] = base_convert($h, 16, 2);
    } // Array of Binary
    $ip = substr(implode('', $ip), 0, $bits); // IP in Binary, only network bits

    // Check network bits match
    if ($subnet == $ip) {
        return true;
    }

    return false;
}

/**
 * @param null $ip
 *
 * @return bool
 */
function cc_ip_blocked($ip = null)
{
    $ip = $ip ? $ip : wpdm_get_client_ip();
    $allblocked = get_option('__wpdm_blocked_ips', '');
    $allblocked = explode("\n", str_replace("\r", "", $allblocked));
    $isblocked = false;
    foreach ($allblocked as $blocked) {
        if (strstr($blocked, '/')) {
            $isblocked = wpdm_ip_in_range($ip, $blocked);
        } else if (strstr($blocked, '*')) {
            preg_match('/' . $blocked . '/', $ip, $matches);
            $isblocked = count($matches) > 0 ? true : false;
        } else if ($ip == $blocked) {
            $isblocked = true;
        }

        if ($isblocked == true) {
            return $isblocked;
        }

    }

    return $isblocked;
}

/**
 * @return string or bool
 */
function cc_get_client_ip()
{
    return __::get_client_ip();
}

/**
 * Validate download link
 *
 * @param $ID
 * @param $_key
 * @param bool $execute
 *
 * @return bool|int
 * @since 4.7.4
 */
//function is_wpdmkey_valid($ID, $_key, $update = false)
//{
//    static $ch = [];
//
//    if ($_key == '') {
//        return 0;
//    } // Invalid
//    $ID = (int)$ID;
//    $_key = wpdm_sanitize_var($_key);
//    $key = "__wpdmkey_{$_key}";
//
//    $xlimit = TempStorage::get("{$key}_{$ID}");
//
//    if (!$xlimit) {
//        $xlimit = get_post_meta($ID, $key, true);
//    }
//
//    if (!$xlimit) {
//        return 0;
//    } // Invalid
//
//    if (!is_array($xlimit) && (int)$xlimit > 0) {
//        $xlimit = array('use' => (int)$xlimit, 'expire' => time() + 360);
//    }
//
//    $xlimit = maybe_unserialize($xlimit);
//
//    if (!is_array($xlimit)) {
//        return 0;
//    }
//
//    $limit = isset($xlimit['use']) ? (int)$xlimit['use'] : 0;
//
//    $expired = false;
//
//    if ($xlimit) {
//        if ($limit <= 0) {
//            delete_post_meta($ID, $key);
//            TempStorage::kill("{$key}_{$ID}");
//
//            return -1; // Limit exceeded
//        } else {
//
//            $limit--;
//            $xlimit['use'] = $limit;
//
//            if ((int)$xlimit['expire'] < time()) {
//                $xlimit['use'] = $limit = 0;
//                $expired = true;
//                delete_post_meta($ID, $key);
//                TempStorage::kill("{$key}_{$ID}");
//            }
//            if ($update && !isset($ch[$_key])) {
//                update_post_meta($ID, $key, $xlimit);
//                TempStorage::set("{$key}_{$ID}", $xlimit);
//            }
//            $ch[$_key] = true;
//            if ($expired) {
//                return -2;
//            } // Time expired
//        }
//    }
//
//    return 1;
//}


/**
 * @param $var
 * @param $index
 * @param $default_or_params
 * @param $validate
 *
 * @return array|float|int|mixed|string|string[]|null
 */

function cc_valueof($var, $index, $default_or_params = [], $validate = '')
{
    include_once plugin_dir_path(__FILE__) . 'CC_Utils.php';
//    error_log("cc_valueof called with index: $index");
    return CC_Utils::cc_valueof($var, $index, $default_or_params, $validate);
//    var_dump(__::valueof($var, $index, $default_or_params, $validate));
}

/**
 * Validate and sanitize input data
 *
 * @param $var
 * @param array $validate
 * @param null $default
 *
 * @return array|float|int|mixed|string|string[]|null
 */
function cc_query_var($var, $validate = array(), $default = null)
{
    return CC_Utils::cc_query_var($var, $validate, $default);
}

/**
 * Sanitize an array or any single value
 *
 * @param $array
 *
 * @return mixed
 */
function cc_sanitize_array($array, $sanitize = 'kses')
{
    return CC_Utils::sanitize_array($array, $sanitize);
}

/**
 * Sanitize any single value
 *
 * @param $value
 *
 * @return string
 */
function cc_sanitize_var($value, $sanitize = 'kses')
{
    return CC_Utils::sanitize_var($value, $sanitize);
}

/**
 * @param $total
 * @param $item_per_page
 * @param int $page
 * @param string $var
 *
 * @return string
 */
function cc_paginate_links($total, $items_per_page, $current_page = 1, $var = 'cp', $params = array())
{
    $items_per_page = $items_per_page > 0 ? $items_per_page : 10;
    $pages = ceil($total / $items_per_page);
    if ($current_page < 1) {
        $current_page = 1;
    }
    $format = isset($params['format']) ? $params['format'] : "?{$var}=%#%";
    $args = array(
        //'base'               => '%_%',
        'format' => $format,
        'total' => $pages,
        'current' => $current_page,
        //'show_all'           => false,
        'end_size' => 2,
        //'mid_size'           => 1,
        'prev_next' => true,
        'prev_text' => isset($params['prev_text']) ? $params['prev_text'] : __('Previous'),
        'next_text' => isset($params['prev_text']) ? $params['next_text'] : __('Next'),
        'type' => 'array',
        //'add_args'           => false,
        //'add_fragment'       => '',
        //'before_page_number' => '',
        //'after_page_number'  => ''
    );
    if (isset($params['base'])) {
        $args['base'] = $params['base'];
    }
    //wpdmprecho($args);
    $pags = paginate_links($args);
    //wpdmprecho($pags);
    $phtml = "";
    $rel = wpdm_valueof($params, 'rel');
    if (is_array($pags)) {
        foreach ($pags as $pagl) {
            $phtml .= "<li>{$pagl}</li>";
        }
        if (isset($params['container'])) {
            $phtml = str_replace("<a", "<a {$rel} data-container='{$params['container']}'", $phtml);
        }
    }
    $async = isset($params['async']) && $params['async'] ? ' async' : '';
    $phtml = "<div class='text-center'><ul class='pagination wpdm-pagination pagination-centered text-center{$async}'>{$phtml}</ul></div>";

    return $phtml;
}

/**
 * @usage Escape script tag
 *
 * @param $html
 *
 * @return null|string|string[]
 */
function cc_escs($html)
{
    return preg_replace('#<script(.*?)>(.*?)</script>#is', '', $html);
}

/**
 * @param null $page_template
 * @param null $pacakge_ID
 *
 * @return mixed|string
 */
function cc_download_button_style($page_template = false, $pacakge_ID = null)
{
    if (is_singular('wpdmpro') || $page_template === true) {
        $ui_button = get_option('__wpdm_ui_download_button');
    } else {
        $ui_button = get_option('__wpdm_ui_download_button_sc');
    }
    $ui_button = wpdm_sanitize_array($ui_button);
    $class = "btn " . (isset($ui_button['color']) ? $ui_button['color'] : 'btn-primary') . " " . (isset($ui_button['size']) ? $ui_button['size'] : '');
    $class = apply_filters("wpdm_download_button_style", $class, $pacakge_ID);

    return $class;
}

function cc_hex2rgb($hex)
{
    list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");

    return "$r, $g, $b";
}

/*** developer fns **/
function ccdd(...$data)
{
    foreach ($data as $datum) {
        echo "<pre>" . print_r($datum, 1) . "</pre>";
    }
    die();
}

function ccprecho($data, $ret = 0)
{
    $echo = "<pre>" . print_r($data, 1) . "</pre>";
    if ($ret == 1) {
        return $echo;
    }
    echo $echo;
}

/*** developer fns **/


/*
function wpdm_package_link($post_link, $post) {
	if ('wpdmpro' === $post->post_type) {
		$terms = wp_get_post_terms($post->ID, 'wpdmcategory');
		if ($terms) {
			$term_slug = array_pop($terms)->slug;
			$post_link = str_replace('%wpdmcategory%', $term_slug, $post_link);
		} else {
			$post_link = str_replace('%wpdmcategory%', '-', $post_link);
		}
	}
	return $post_link;
}
add_filter('post_type_link', 'wpdm_package_link', 10, 2);

function wpdm_remove_base_slug($post_link, $post) {
    if ('wpdmpro' === $post->post_type && 'publish' === $post->post_status) {
        $post_link = str_replace('/download/', '/', $post_link);
    }
    return $post_link;
}
add_filter('post_type_link', 'wpdm_remove_base_slug', 10, 2);

function wpdm_parse_request($query) {
    if (!$query->is_main_query() || 2 != count($query->query) || !isset($query->query['page'])) {
        return;
    }

    if (!empty($query->query['name'])) {
        $query->set('post_type', array('post', 'wpdmpro', 'page'));
    }
}
add_action('pre_get_posts', 'wpdm_parse_request');

*/
