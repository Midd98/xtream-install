<?php
/*Rev:26.09.18r0*/

/** DECRYPT FUNCTION */
function eaaB451eF7a60c6D480E43B6C15a14A1($input, $key)
{
    $index = 0;
    $output = '';
    foreach (str_split($input) as $char) {
        $output .= chr(ord($char) ^ ord($key[$index++ % strlen($key)]));
        //e0120f63eb0a87f1acce7ef698d63a60:
    }
    return $output;
}

/** WATCHDOG DATA */
function D6E530a9573198395bDB5822b82478E2()
{
    $cpu_info = mdd_hardware_info();
    
    $hardware_info = array();
    $hardware_info['cpu'] = $cpu_info['cpu_usage'];
    $hardware_info['cpu_cores'] = $cpu_info['cpu_cores'];
    $hardware_info['cpu_avg'] = intval(sys_getloadavg()[0] * 100 / $hardware_info['cpu_cores']);
    if ($hardware_info['cpu_avg'] > 100) {
        $hardware_info['cpu_avg'] = 100;
    }
    $has_available_column = (int) trim(shell_exec('free | grep -c available'));
    if ($has_available_column == 0) {
        $hardware_info['total_mem'] = intval(shell_exec('/usr/bin/free -tk | grep -i Mem: | awk \'{print $2}\''));
        $hardware_info['total_mem_free'] = intval(shell_exec('/usr/bin/free -tk | grep -i Mem: | awk \'{print $4+$6+$7}\''));
    } else {
        $hardware_info['total_mem'] = intval(shell_exec('/usr/bin/free -tk | grep -i Mem: | awk \'{print $2}\''));
        $hardware_info['total_mem_free'] = intval(shell_exec('/usr/bin/free -tk | grep -i Mem: | awk \'{print $7}\''));
    }
    $hardware_info['total_mem_used'] = $hardware_info['total_mem'] - $hardware_info['total_mem_free'];
    $hardware_info['total_mem_used_percent'] = (int) $hardware_info['total_mem_used'] / $hardware_info['total_mem'] * 100;
    $hardware_info['total_disk_space'] = disk_total_space(IPTV_PANEL_DIR);
    $hardware_info['uptime'] = B46EFa30b8Cf4A7596D9d54730Adb795();
    $hardware_info['total_running_streams'] = intval(shell_exec('ps ax | grep -v grep | grep ffmpeg | grep -c ' . FFMPEG_PATH));

    $hardware_info['bytes_sent'] = $cpu_info['bytes_sent'];
    $hardware_info['bytes_received'] = $cpu_info['bytes_received'];

    $hardware_info['cpu_load_average'] = sys_getloadavg()[0];
    return $hardware_info;
}
function e6A2B39B5861D06ca4034887864A5Fb5()
{
    $mobile_patterns = array('/iphone/i' => 'iPhone', '/ipod/i' => 'iPod', '/ipad/i' => 'iPad', '/android/i' => 'Android', '/blackberry/i' => 'BlackBerry', '/webos/i' => 'Mobile');
    foreach ($mobile_patterns as $pattern => $device_name) {
        if (preg_match($pattern, $_SERVER['HTTP_USER_AGENT'])) {
            return true;
        }
    }
    return false;
}
function c39eD4eaD88eD7C28c7C17F4FBb37669($array, $key, $value)
{
    $results = array();
    B437c8Ac70D749dAD4936900DBa780F9($array, $key, $value, $results);
    return $results;
}
function B437c8AC70D749Dad4936900dbA780f9($array, $key, $value, &$results)
{
    if (!is_array($array)) {
        return;
    }
    if (isset($array[$key]) && $array[$key] == $value) {
        $results[] = $array;
    }
    foreach ($array as $item) {
        b437c8Ac70d749dad4936900DBA780f9($item, $key, $value, $results);
        //Ee858ab20550647c62f6e4338c6cadc1:
    }
}
function BBd9e78AC32626E138e758e840305a7C($pid_file, $timeout = 600)
{
    if (file_exists($pid_file)) {
        $pid = trim(file_get_contents($pid_file));
        if (file_exists('/proc/' . $pid)) {
            if (time() - filemtime($pid_file) < $timeout) {
                die('Running...');
            }
            posix_kill($pid, 9);
        }
    }
    file_put_contents($pid_file, getmypid());
    return false;
}

/** CheckFlood */
/** This function checks if an IP address has exceeded the flood limit and blocks it if necessary. */
function D9F93B7c177e377D0BbfE315eAeAE505()
{
    global $f566700a43ee8e1f0412fe10fbdf03df;
    if (a78BF8D35765Be2408c50712cE7A43ad::$settings['flood_limit'] == 0) {
        return;
    }
    $ip = Cd89785224751ccA8017139DAF9E891e::E1f75a50F74a8f4E2129BA474f45D670();
    if (empty($ip) || in_array($ip, Cd89785224751ccA8017139Daf9E891e::AB69E1103c96ee33fE21A6453d788925())) {
        return;
    }
    $excluded_ips = array_filter(array_unique(explode(',', A78Bf8d35765bE2408C50712Ce7A43aD::$settings['flood_ips_exclude'])));
    if (in_array($ip, $excluded_ips)) {
        return;
    }
    $flood_file = TMP_DIR . $ip . '.flood';
    if (file_exists($flood_file)) {
        $flood_data = json_decode(file_get_contents($flood_file), true);
        $flood_seconds = a78BF8D35765be2408C50712cE7A43ad::$settings['flood_seconds'];
        $flood_limit = A78BF8D35765bE2408C50712CE7A43Ad::$settings['flood_limit'];
        if (time() - $flood_data['last_request'] <= $flood_seconds) {
            ++$flood_data['requests'];
            if ($flood_data['requests'] >= $flood_limit) {
                $f566700a43ee8e1f0412fe10fbdf03df->query('INSERT INTO `blocked_ips` (`ip`,`notes`,`date`) VALUES(\'%s\',\'%s\',\'%d\')', $ip, 'FLOOD ATTACK', time());
                A7785208D901bEa02B65446067CFd0B3::F320B6A3920944D8a18D7949c8abAcE4(array_keys(a78BF8D35765be2408c50712cE7A43ad::$StreamingServers), "sudo /sbin/iptables -A INPUT -s {$ip} -j DROP");
                unlink($flood_file);
                return;
            }
            $flood_data['last_request'] = time();
            file_put_contents($flood_file, json_encode($flood_data), LOCK_EX);
        } else {
            $flood_data['requests'] = 0;
            $flood_data['last_request'] = time();
            file_put_contents($flood_file, json_encode($flood_data), LOCK_EX);
        }
    } else {
        file_put_contents($flood_file, json_encode(array('requests' => 0, 'last_request' => time())), LOCK_EX);
    }
}

/** GetEPGStream */
/** This function retrieves the EPG stream information for a given stream ID. */
function b66dac37e77D0B4B60e2De1e5e4FA184($stream_id, $only_upcoming = false)
{
    global $f566700a43ee8e1f0412fe10fbdf03df;
    $f566700a43ee8e1f0412fe10fbdf03df->query('SELECT `type`,`movie_propeties`,`epg_id`,`channel_id` FROM `streams` WHERE `id` = \'%d\'', $stream_id);
    if ($f566700a43ee8e1f0412fe10fbdf03df->d1E5cE3B87BB868B9E6eFD39aA355a4F() > 0) {
        $stream = $f566700a43ee8e1f0412fe10fbdf03df->f1eD191d78470660eDff4a007696BC1f();
        if ($stream['type'] != 2) {
            if ($only_upcoming) {
                $f566700a43ee8e1f0412fe10fbdf03df->query('SELECT * FROM `epg_data` WHERE `epg_id` = \'%d\' AND `channel_id` = \'%s\' AND `end` >= \'%s\'', $stream['epg_id'], $stream['channel_id'], date('Y-m-d H:i:00'));
            } else {
                $f566700a43ee8e1f0412fe10fbdf03df->query('SELECT * FROM `epg_data` WHERE `epg_id` = \'%d\' AND `channel_id` = \'%s\'', $stream['epg_id'], $stream['channel_id']);
            }
            return $f566700a43ee8e1f0412fe10fbdf03df->C126fd559932F625CdF6098d86C63880();
        } else {
            return json_decode($stream['movie_propeties'], true);
        }
    }
    return array();
}

function mdd_hardware_info(){
    // CPU hardware
    $cpu_cores = (int) shell_exec(
        "lscpu -p=CORE,SOCKET 2>/dev/null | grep -v '^#' | sort -u | wc -l"
    );

    $threads = (int) shell_exec(
        "lscpu -p=CPU 2>/dev/null | grep -v '^#' | wc -l"
    );

    // Sin lscpu (o salida vacía): caer a /proc/cpuinfo y nunca devolver 0
    if ($threads < 1) {
        $threads = max(1, (int) shell_exec("grep -c '^processor' /proc/cpuinfo 2>/dev/null"));
    }
    if ($cpu_cores < 1) {
        $cpu_cores = $threads;
    }

    // CPU usage - primera muestra
    $cpu_stat1 = array_pad(preg_split(
        '/\s+/',
        trim((string) shell_exec("head -n 1 /proc/stat 2>/dev/null"))
    ), 6, 0);

    $cpu_total1 = array_sum(array_slice($cpu_stat1, 1));
    $cpu_idle1 = (int)$cpu_stat1[4] + (int)$cpu_stat1[5];


    $network_interface = a78BF8D35765BE2408C50712cE7a43Ad::$StreamingServers[SERVER_ID]['network_interface'];
    $bytes_sent = $bytes_received = $network_interface_speed = NULL;
    // Solo medir si la interfaz existe de verdad en este servidor
    $network_stats_dir = '/sys/class/net/' . $network_interface . '/statistics/';
    $has_network_interface = !empty($network_interface)
        && is_readable($network_stats_dir . 'tx_bytes')
        && is_readable($network_stats_dir . 'rx_bytes');

    if ($has_network_interface) {
        // En interfaces virtuales (virtio, bond, veth) leer speed falla o da -1
        $network_interface_speed = (int) trim((string) @file_get_contents('/sys/class/net/' . $network_interface . '/speed'));
        $network_interface_tx1 = (float) trim(file_get_contents($network_stats_dir . 'tx_bytes'));
        $network_interface_rx1 = (float) trim(file_get_contents($network_stats_dir . 'rx_bytes'));
    }

    /******************************************* */
    sleep(1);
    /******************************************* */

    if ($has_network_interface) {
        $network_interface_tx2 = (float) trim(file_get_contents($network_stats_dir . 'tx_bytes'));
        $network_interface_rx2 = (float) trim(file_get_contents($network_stats_dir . 'rx_bytes'));
        /** */
        $bytes_sent = round(($network_interface_tx2 - $network_interface_tx1) / 1024 * 0.0078125, 2);
        $bytes_received = round(($network_interface_rx2 - $network_interface_rx1) / 1024 * 0.0078125, 2);
    }

    // CPU usage - segunda muestra
    $cpu_stat2 = array_pad(preg_split(
        '/\s+/',
        trim((string) shell_exec("head -n 1 /proc/stat 2>/dev/null"))
    ), 6, 0);

    $cpu_total2 = array_sum(array_slice($cpu_stat2, 1));
    $cpu_idle2 = (int)$cpu_stat2[4] + (int)$cpu_stat2[5];

    // Calcular porcentaje
    $cpu_total_diff = $cpu_total2 - $cpu_total1;
    $cpu_idle_diff = $cpu_idle2 - $cpu_idle1;

    $cpu_usage = 0;

    if ($cpu_total_diff > 0) {
        $cpu_usage = round(
            100 * ($cpu_total_diff - $cpu_idle_diff) / $cpu_total_diff,
            2
        );
    }

    return [
        'cpu_cores' => $cpu_cores,
        'threads' => $threads,
        'cpu_usage' => $cpu_usage,
        'network_interface_speed' => $network_interface_speed > 0 ? $network_interface_speed : null,
        'bytes_sent' => $bytes_sent,
        'bytes_received' => $bytes_received
    ];
}

/** GetCPUUsage */
/** This function calculates the CPU usage based on the system's process information. */
function a072E3167c4Fd73EB67540546C961B7e()
{
    $cpu_percent_sum = intval(shell_exec('ps aux|awk \'NR > 0 { s +=$3 }; END {print s}\''));
    $cpu_count = intval(shell_exec('grep --count processor /proc/cpuinfo'));
    return intval($cpu_percent_sum / $cpu_count);
}
/** GetCPUUsageByProcess */
/** This function calculates the CPU usage based on the system's process information. */
function B9361CDF8F8f200F06F546758512060c($sn, $mac, $ver, $stb_type, $image_version, $device_id, $device_id2, $hw_version, $ip, $skip_device_check, $req_type, $req_action)
{
    global $f566700a43ee8e1f0412fe10fbdf03df;
    $mac = base64_encode(strtoupper(urldecode($mac)));
    $verify_device = false;
    if (!$skip_device_check && (!empty($ver) || !empty($stb_type) || !empty($image_version) || !empty($device_id) || !empty($device_id2) || !empty($hw_version))) {
        $verify_device = true;
    }
    if (!$skip_device_check && !$verify_device && $req_type != 'stb' && $req_action != 'set_fav' && file_exists(TMP_DIR . 'stalker_' . md5($mac))) {
        $cached_profile = json_decode(file_get_contents(TMP_DIR . 'stalker_' . md5($mac)), true);
        return empty($cached_profile) ? false : $cached_profile;
    }
    $f566700a43ee8e1f0412fe10fbdf03df->query('SELECT * FROM `mag_devices` t1
                      INNER JOIN `users` t2 ON t2.id = t1.user_id
                      WHERE t1.`mac` = \'%s\'
                      LIMIT 1', $mac);
    if ($f566700a43ee8e1f0412fe10fbdf03df->D1E5cE3b87BB868B9e6EfD39Aa355a4F() > 0) {
        $device = $f566700a43ee8e1f0412fe10fbdf03df->f1ed191d78470660edFF4a007696Bc1f();
        $device['allowed_ips'] = json_decode($device['allowed_ips'], true);
        if ($device['admin_enabled'] == 0 || $device['enabled'] == 0) {
            return false;
        }
        if (!empty($device['exp_date']) && time() > $device['exp_date']) {
            return false;
        }
        if (!empty($device['allowed_ips']) && !in_array($ip, array_map('gethostbyname', $device['allowed_ips']))) {
            return false;
        }
        if ($verify_device) {
            $f566700a43ee8e1f0412fe10fbdf03df->query('UPDATE `mag_devices` SET `ver` = \'%s\' WHERE `mag_id` = \'%d\'', $ver, $device['mag_id']);
            if (!empty(A78bf8D35765bE2408c50712cE7a43aD::$settings['allowed_stb_types']) && !in_array(strtolower($stb_type), a78BF8D35765BE2408C50712CE7A43Ad::$settings['allowed_stb_types'])) {
                return false;
            }
            if ($device['lock_device'] == 1 && !empty($device['sn']) && $device['sn'] !== $sn) {
                return false;
            }
            if ($device['lock_device'] == 1 && !empty($device['device_id']) && $device['device_id'] !== $device_id) {
                return false;
            }
            if ($device['lock_device'] == 1 && !empty($device['device_id2']) && $device['device_id2'] !== $device_id2) {
                return false;
            }
            if ($device['lock_device'] == 1 && !empty($device['hw_version']) && $device['hw_version'] !== $hw_version) {
                return false;
            }
            if (!empty(A78BF8D35765be2408C50712Ce7A43AD::$settings['stalker_lock_images']) && !in_array($ver, A78bF8D35765bE2408c50712CE7a43aD::$settings['stalker_lock_images'])) {
                return false;
            }
            $geoip = new Ea991Ba3ec74F0Fb90Acc94C2d2dE518(GEOIP2_FILENAME);
            $country_code = $geoip->c6A76952b4cef18F3C98C0E6A9Dd1274($ip)['registered_country']['iso_code'];
            $geoip->close();
            if (!empty($country_code)) {
                $has_forced_country = !empty($device['forced_country']) ? true : false;
                if ($has_forced_country && $device['forced_country'] != 'ALL' && $country_code != $device['forced_country'] || !$has_forced_country && !in_array('ALL', a78bF8d35765Be2408C50712ce7a43Ad::$settings['allow_countries']) && !in_array($country_code, a78bF8D35765bE2408C50712CE7a43aD::$settings['allow_countries'])) {
                    return false;
                }
            }
            $f566700a43ee8e1f0412fe10fbdf03df->query('UPDATE `mag_devices` SET `ip` = \'%s\',`stb_type` = \'%s\',`sn` = \'%s\',`ver` = \'%s\',`image_version` = \'%s\',`device_id` = \'%s\',`device_id2` = \'%s\',`hw_version` = \'%s\' WHERE `mag_id` = \'%d\'', $ip, htmlentities($stb_type), htmlentities($sn), htmlentities($ver), htmlentities($image_version), htmlentities($device_id), htmlentities($device_id2), htmlentities($hw_version), $device['mag_id']);
        }
        $device['fav_channels'] = !empty($device['fav_channels']) ? json_decode($device['fav_channels'], true) : array();
        if (empty($device['fav_channels']['live'])) {
            $device['fav_channels']['live'] = array();
        }
        if (empty($device['fav_channels']['movie'])) {
            $device['fav_channels']['movie'] = array();
        }
        if (empty($device['fav_channels']['radio_streams'])) {
            $device['fav_channels']['radio_streams'] = array();
        }
        $device['get_profile_vars'] = $device;
        unset($device['get_profile_vars']['use_embedded_settings'], $device['get_profile_vars']['mag_id'], $device['get_profile_vars']['user_id'], $device['get_profile_vars']['ver'], $device['get_profile_vars']['sn'], $device['get_profile_vars']['device_id'], $device['get_profile_vars']['device_id2'], $device['get_profile_vars']['spdif_mode'], $device['get_profile_vars']['mag_player'], $device['get_profile_vars']['fav_channels'], $device['get_profile_vars']['token'], $device['get_profile_vars']['lock_device'], $device['get_profile_vars']['member_id'], $device['get_profile_vars']['username'], $device['get_profile_vars']['exp_date'], $device['get_profile_vars']['admin_enabled'], $device['get_profile_vars']['enabled'], $device['get_profile_vars']['admin_notes'], $device['get_profile_vars']['reseller_notes'], $device['get_profile_vars']['bouquet'], $device['get_profile_vars']['max_connections'], $device['get_profile_vars']['is_restreamer'], $device['get_profile_vars']['allowed_ips'], $device['get_profile_vars']['allowed_ua'], $device['get_profile_vars']['is_trial'], $device['get_profile_vars']['created_at'], $device['get_profile_vars']['created_by'], $device['get_profile_vars']['pair_id'], $device['get_profile_vars']['is_mag'], $device['get_profile_vars']['is_e2'], $device['get_profile_vars']['force_server_id'], $device['get_profile_vars']['is_isplock'], $device['get_profile_vars']['as_number'], $device['get_profile_vars']['isp_desc'], $device['get_profile_vars']['forced_country'], $device['get_profile_vars']['is_stalker'], $device['get_profile_vars']['bypass_ua'], $device['get_profile_vars']['expires']);
        $device['mag_player'] = trim($device['mag_player']);
        file_put_contents(TMP_DIR . 'stalker_' . md5($mac), json_encode($device));
        return $device;
    } else {
        file_put_contents(TMP_DIR . 'stalker_' . md5($mac), json_encode(array()));
        return false;
    }
    return false;
}
/** GetStreamCategories */
/** This function retrieves the stream categories based on the provided category type. */
function b303f4b9bCFA8d2FfC2Ae41c5d2aA387($category_type = null)
{
    global $f566700a43ee8e1f0412fe10fbdf03df;
    if (is_string($category_type)) {
        $f566700a43ee8e1f0412fe10fbdf03df->query('SELECT t1.* FROM `stream_categories` t1 WHERE t1.category_type = \'%s\' GROUP BY t1.id ORDER BY t1.cat_order ASC', $category_type);
    } else {
        $f566700a43ee8e1f0412fe10fbdf03df->query('SELECT t1.* FROM `stream_categories` t1 ORDER BY t1.cat_order ASC');
    }
    return $f566700a43ee8e1f0412fe10fbdf03df->D1e5CE3B87bb868B9e6efd39Aa355A4f() > 0 ? $f566700a43ee8e1f0412fe10fbdf03df->c126fd559932F625Cdf6098d86c63880(true, 'id') : array();
}
/** GetUniqueID */
/** This function generates a unique ID based on the system's unique identifier. */
function AfFb052CcA396818D81004fF99Db49AA()
{
    return substr(md5(A78bf8D35765BE2408c50712CE7a43AD::$settings['unique_id']), 0, 15);
}
/** GetStreamURL */
/** This function generates the stream URL based on the provided parameters. */
function Ea3020592126F8e67C0825492484aEF2($user_id, $device_key, $output_key = 'ts', $force_download = false)
{
    global $f566700a43ee8e1f0412fe10fbdf03df;
    if (empty($device_key)) {
        return false;
    }
    if ($output_key == 'mpegts') {
        $output_key = 'ts';
    }
    if ($output_key == 'hls') {
        $output_key = 'm3u8';
    }
    if (empty($output_key)) {
        $f566700a43ee8e1f0412fe10fbdf03df->query('SELECT t1.output_ext FROM `access_output` t1 INNER JOIN `devices` t2 ON t2.default_output = t1.access_output_id AND `device_key` = \'%s\'', $device_key);
    } else {
        $f566700a43ee8e1f0412fe10fbdf03df->query('SELECT t1.output_ext FROM `access_output` t1 WHERE `output_key` = \'%s\'', $output_key);
    }
    if ($f566700a43ee8e1f0412fe10fbdf03df->d1E5ce3b87BB868b9e6efD39aA355a4F() <= 0) {
        return false;
    }
    $output_ext = $f566700a43ee8e1f0412fe10fbdf03df->b98CE8b3899e362093173CC5eB4146b9();
    $user_info = cD89785224751cCA8017139dAF9E891e::E5550592AA298dD1d5ee59cdcE063a12($user_id, null, null, true, true, false);
    if (empty($user_info)) {
        return false;
    }
    if (!empty($user_info['exp_date']) && time() >= $user_info['exp_date']) {
        return false;
    }
    if (A78Bf8d35765Be2408C50712ce7A43Ad::$settings['use_mdomain_in_lists'] == 1) {
        $server_url = a78BF8D35765bE2408C50712ce7A43ad::$StreamingServers[SERVER_ID]['site_url'];
    } else {
        list($host, $port) = explode(':', $_SERVER['HTTP_HOST']);
        $server_url = a78bF8d35765BE2408c50712cE7a43Ad::$StreamingServers[SERVER_ID]['server_protocol'] . '://' . $host . ':' . a78Bf8D35765Be2408c50712ce7a43aD::$StreamingServers[SERVER_ID]['request_port'] . '/';
    }
    $rtmp_streams = array();
    if ($output_key == 'rtmp') {
        $f566700a43ee8e1f0412fe10fbdf03df->query('SELECT t1.id,t2.server_id FROM 
                         `streams` t1
                          INNER JOIN `streams_sys` t2 ON t2.stream_id = t1.id
                          WHERE t1.rtmp_output = 1');
        $rtmp_streams = $f566700a43ee8e1f0412fe10fbdf03df->c126fd559932F625CdF6098D86C63880(true, 'id', false, 'server_id');
    }
    if (empty($output_ext)) {
        $output_ext = 'ts';
    }
    $f566700a43ee8e1f0412fe10fbdf03df->query('SELECT t1.*,t2.*
                              FROM `devices` t1
                              LEFT JOIN `access_output` t2 ON t2.access_output_id = t1.default_output
                              WHERE t1.device_key = \'%s\' LIMIT 1', $device_key);
    if ($f566700a43ee8e1f0412fe10fbdf03df->D1e5ce3b87BB868b9E6eFd39aa355A4f() > 0) {
        $device = $f566700a43ee8e1f0412fe10fbdf03df->F1ED191D78470660EDFF4A007696bC1F();
        $playlist = '';
        if (!empty($user_info['series_ids'])) {
            $series_list = A78BF8d35765be2408c50712ce7a43aD::DcA7Aa6Db7C4ce371e41571a19bcE930();
            foreach ($series_list as $series_id => $series) {
                if (!in_array($series_id, $user_info['series_ids'])) {
                    continue;
                }
                foreach ($series['series_data'] as $season_num => $episodes) {
                    $episode_num = 0;
                    foreach ($episodes as $stream_id => $episode) {
                        $movie_properties = A78bf8d35765Be2408c50712CE7a43aD::CAdeb9125b2E81B183688842C5Ac3ad7($stream_id);
                        $episode['live'] = 0;
                        if (a78bF8D35765Be2408c50712Ce7A43AD::$settings['series_custom_name'] == 0) {
                            $episode['stream_display_name'] = $series['title'] . ' S' . sprintf('%02d', $season_num) . ' E' . sprintf('%02d', ++$episode_num);
                        } else {
                            $episode['stream_display_name'] = $series['title'] . ' S' . sprintf('%02d', $season_num) . " {$episode['stream_display_name']}";
                        }
                        $episode['movie_propeties'] = array('movie_image' => !empty($movie_properties['movie_image']) ? $movie_properties['movie_image'] : $series['cover']);
                        $episode['type_output'] = 'series';
                        $episode['category_name'] = $series['category_name'];
                        $episode['id'] = $stream_id;
                        $user_info['channels'][$stream_id] = $episode;
                    }
                }
                //edf6b514e94d7a983d640372e2b7305c:
            }
        }
        if ($device_key == 'starlivev5') {
            $starlive_data = array();
            $starlive_data['iptvstreams_list'] = array();
            $starlive_data['iptvstreams_list']['@version'] = 1;
            $starlive_data['iptvstreams_list']['group'] = array();
            $starlive_data['iptvstreams_list']['group']['name'] = 'IPTV';
            $starlive_data['iptvstreams_list']['group']['channel'] = array();
            foreach ($user_info['channels'] as $stream) {
                $stream_properties = !isset($stream['movie_propeties']) ? A78Bf8d35765be2408C50712cE7a43ad::CaDeb9125b2E81B183688842c5AC3Ad7($channel['id']) : $stream['movie_propeties'];
                if (!empty($stream['stream_source'])) {
                    $stream_url = str_replace(' ', '%20', json_decode($stream['stream_source'], true)[0]);
                    $stream_icon = !empty($stream_properties['movie_image']) ? $stream_properties['movie_image'] : $stream['stream_icon'];
                } else {
                    $stream_url = $server_url . "{$stream['type_output']}/{$user_info['username']}/{$user_info['password']}/";
                    if ($stream['live'] == 0) {
                        $stream_url .= $stream['id'] . '.' . dc53Ae228df72D4C140Fda7FD5E7e0Be($stream['target_container']);
                        if (!empty($stream_properties['movie_image'])) {
                            $stream_icon = $stream_properties['movie_image'];
                        }
                    } else {
                        $stream_url .= $stream['id'] . '.' . $output_ext;
                        $stream_icon = $stream['stream_icon'];
                    }
                }
                $channel = array();
                $channel['name'] = $stream['stream_display_name'];
                $stream_icon = '';
                $channel['icon'] = $stream_icon;
                $channel['stream_url'] = $stream_url;
                $channel['stream_type'] = 0;
                $starlive_data['iptvstreams_list']['group']['channel'][] = $channel;
            }
            $playlist = json_encode((object) $starlive_data);
        } else {
            if (!empty($device['device_header'])) {
                $playlist = str_replace(array('{BOUQUET_NAME}', '{USERNAME}', '{PASSWORD}', '{SERVER_URL}', '{OUTPUT_KEY}'), array(a78Bf8d35765bE2408c50712cE7a43aD::$settings['bouquet_name'], $user_info['username'], $user_info['password'], $server_url, $output_key), $device['device_header']) . '
';
            }
            if (!empty($device['device_conf'])) {
                if (preg_match('/\\{URL\\#(.*?)\\}/', $device['device_conf'], $url_matches)) {
                    $url_encode_chars = str_split($url_matches[1]);
                    $url_placeholder = $url_matches[0];
                } else {
                    $url_encode_chars = array();
                    $url_placeholder = '{URL}';
                }
                foreach ($user_info['channels'] as $channel) {
                    $stream_properties = !isset($channel['movie_propeties']) ? A78Bf8D35765Be2408c50712ce7A43ad::CADEb9125B2E81b183688842c5AC3AD7($channel['id']) : $channel['movie_propeties'];
                    if (!empty($channel['stream_source'])) {
                        $stream_url = str_replace(' ', '%20', json_decode($channel['stream_source'], true)[0]);
                        $stream_icon = !empty($stream_properties['movie_image']) ? $stream_properties['movie_image'] : $channel['stream_icon'];
                    } else if ($channel['live'] == 0) {
                        $stream_url = $server_url . "{$channel['type_output']}/{$user_info['username']}/{$user_info['password']}/{$channel['id']}." . Dc53aE228dF72D4C140FDa7Fd5E7e0bE($channel['target_container']);
                        if (!empty($stream_properties['movie_image'])) {
                            $stream_icon = $stream_properties['movie_image'];
                        }
                    } else {
                        if ($output_key == 'rtmp' && array_key_exists($channel['id'], $rtmp_streams)) {
                            $rtmp_server_ids = array_values(array_keys($rtmp_streams[$channel['id']]));
                            if (in_array($user_info['force_server_id'], $rtmp_server_ids)) {
                                $server_id = $user_info['force_server_id'];
                            } else if (A78bf8D35765be2408c50712ce7a43ad::$settings['rtmp_random'] == 1) {
                                $server_id = $rtmp_server_ids[array_rand($rtmp_server_ids, 1)];
                            } else {
                                $server_id = $rtmp_server_ids[0];
                            }
                            $stream_url = a78bF8d35765be2408C50712ce7A43Ad::$StreamingServers[$server_id]['rtmp_server'] . "{$channel['id']}?username={$user_info['username']}&password={$user_info['password']}";
                        } else if (!file_exists(TMP_DIR . 'new_rewrite') || $output_ext != 'ts') {
                            $stream_url = $server_url . "{$channel['type_output']}/{$user_info['username']}/{$user_info['password']}/{$channel['id']}.{$output_ext}";
                        } else {
                            $stream_url = $server_url . "{$user_info['username']}/{$user_info['password']}/{$channel['id']}";
                        }
                        $stream_icon = $channel['stream_icon'];
                    }
                    $esr_id = $channel['live'] == 1 ? 1 : 4097;
                    $sid = !empty($channel['custom_sid']) ? $channel['custom_sid'] : ':0:1:0:0:0:0:0:0:0:';
                    $playlist .= str_replace(array($url_placeholder, '{ESR_ID}', '{SID}', '{CHANNEL_NAME}', '{CHANNEL_ID}', '{CATEGORY}', '{CHANNEL_ICON}'), array(str_replace($url_encode_chars, array_map('urlencode', $url_encode_chars), $stream_url), $esr_id, $sid, $channel['stream_display_name'], $channel['channel_id'], $channel['category_name'], $stream_icon), $device['device_conf']) . "\r\n";
                }
                $playlist .= $device['device_footer'];
                $playlist = trim($playlist);
            }
        }
        if ($force_download === true) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Disposition: attachment; filename="' . str_replace('{USERNAME}', $user_info['username'], $device['device_filename']) . '"');
            header('Content-Length: ' . strlen($playlist));
            echo $playlist;
            die;
        }
        return $playlist;
    }
    return false;
}
/** GetPreferredContainer */
/** This function determines the preferred container format based on the provided list and priority settings. */
function dc53ae228Df72d4C140FdA7FD5e7e0bE($containers, $is_stalker = false)
{
    $decoded = json_decode($containers, true);
    if (is_array($decoded)) {
        $containers = array_map('strtolower', $decoded);
    } else {
        return $containers;
    }
    $priority = $is_stalker ? a78bF8d35765bE2408C50712Ce7A43aD::$settings['stalker_container_priority'] : a78bF8d35765be2408C50712cE7a43AD::$settings['gen_container_priority'];
    if (is_array($priority)) {
        foreach ($priority as $container) {
            if (in_array($container, $containers)) {
                return $container;
            }
        }
    }
    return $containers[0];
}

/** GetUserActivity */
/** This function retrieves the user activity based on the specified type ('open' or 'closed') and optional server ID. */
function f0bb8dBEaB7fb0ECcCc0a73980dBF47A($type, $server_id = null)
{
    global $f566700a43ee8e1f0412fe10fbdf03df;
    $where = '';
    if (!empty($server_id)) {
        $where = 'WHERE t1.server_id = \'' . intval($server_id) . '\'';
    }
    switch ($type) {
        case 'open':
            $query = " SELECT t1.*,t2.*,t3.*,t5.bitrate FROM `user_activity_now` t1 LEFT JOIN `users` t2 ON t2.id = t1.user_id LEFT JOIN `streams` t3 ON t3.id = t1.stream_id LEFT JOIN `streams_sys` t5 ON t5.stream_id = t1.stream_id AND t5.server_id = t1.server_id {$where} ORDER BY t1.activity_id ASC";
            break;
        case 'closed':
            $query = " SELECT t1.*,t2.*,t3.*,t5.bitrate FROM `user_activity` t1 LEFT JOIN `users` t2 ON t2.id = t1.user_id LEFT JOIN `streams` t3 ON t3.id = t1.stream_id LEFT JOIN `streams_sys` t5 ON t5.stream_id = t1.stream_id AND t5.server_id = t1.server_id {$where} ORDER BY t1.activity_id ASC";
            break;
    }
    $f566700a43ee8e1f0412fe10fbdf03df->query($query);
    return $f566700a43ee8e1f0412fe10fbdf03df->C126fD559932F625CdF6098D86c63880(true, 'user_id', false);
}

/** RefreshCrontab */
/** This function refreshes the crontab by scanning the CRON_PATH directory and updating the crontab entries accordingly. */
function ec2283305A3A0ABb64fab98987118fb7()
{
    if (file_exists(TMP_DIR . 'crontab_refresh')) {
        return false;
    }
    $cron_files = scandir(CRON_PATH);
    $panel_jobs = array();
    foreach ($cron_files as $file_name) {
        $file_path = CRON_PATH . $file_name;
        if (!is_file($file_path)) {
            continue;
        }
        if (pathinfo($file_path, PATHINFO_EXTENSION) != 'php') {
            continue;
        }
        if ($file_name != 'epg.php') {
            $schedule = '*/1 * * * *';
        } else {
            $schedule = '0 1 * * *';
        }
        $panel_jobs[] = "{$schedule} " . PHP_BIN . ' ' . $file_path . ' # Xtream-Codes IPTV Panel';
        //bd1f38014f47ae6ac7939ea778c93f0f:
    }
    $current_crontab = trim(shell_exec('crontab -l'));
    if (!empty($current_crontab)) {
        $crontab_lines = explode('
', $current_crontab);
        $crontab_lines = array_map('trim', $crontab_lines);
        if ($crontab_lines == $panel_jobs) {
            file_put_contents(TMP_DIR . 'crontab_refresh', 1);
            return true;
        }
        $line_count = count($crontab_lines);
        $i = 0;
        while ($i < $line_count) {
            if (stripos($crontab_lines[$i], CRON_PATH)) {
                unset($crontab_lines[$i]);
            }
            $i++;
        }
        foreach ($panel_jobs as $job) {
            array_push($crontab_lines, $job);
            //E0cdf07b3f2860dc2666ce4b7579acac:
        }
    } else {
        $crontab_lines = $panel_jobs;
    }
    shell_exec('crontab -r');
    $tmp_file = tempnam('/tmp', 'crontab');
    $handle = fopen($tmp_file, 'w');
    fwrite($handle, implode('
', $crontab_lines) . '
');
    fclose($handle);
    shell_exec("crontab {$tmp_file}");
    @unlink($tmp_file);
    file_put_contents(TMP_DIR . 'crontab_refresh', 1);
}

/** CheckDatabaseEntry */
/** This function checks if a specific entry exists in the database table based on the provided column and value. */
function Ce15043404Aa3e950Fc9c9dd8bc0325A($table, $column, $value)
{
    global $f566700a43ee8e1f0412fe10fbdf03df;
    $f566700a43ee8e1f0412fe10fbdf03df->query("SELECT * FROM `{$table}` WHERE `{$column}` = '%s'", $value);
    if ($f566700a43ee8e1f0412fe10fbdf03df->D1e5Ce3B87bB868B9e6efD39aA355a4F() > 0) {
        return true;
    }
    return false;
}

/** GetSystemUptime */
/** This function retrieves the system uptime in a human-readable format. */
function B46efa30b8CF4A7596d9d54730ADB795()
{
    if (file_exists('/proc/uptime') and is_readable('/proc/uptime')) {
        $uptime_parts = explode(' ', file_get_contents('/proc/uptime'));
        return A569c892851b08f971E30637bbFB52A0(intval($uptime_parts[0]));
    }
    return '';
}
/** FormatUptime */
/** This function formats the uptime in seconds into a human-readable string. */
function A569c892851b08f971E30637bbFb52a0($total_seconds)
{
    $minute = 60;
    $hour = 60 * $minute;
    $day = 24 * $hour;
    $days = (int) floor($total_seconds / $day);
    $rem_after_days = $total_seconds % $day;
    $hours = (int) floor($rem_after_days / $hour);
    $rem_after_hours = $rem_after_days % $hour;
    $minutes = (int) floor($rem_after_hours / $minute);
    $rem_seconds = $rem_after_hours % $minute;
    $seconds = (int) ceil($rem_seconds);
    $formatted = '';
    if ($days != 0) {
        $formatted .= "{$days}d ";
    }
    if ($hours != 0) {
        $formatted .= "{$hours}h ";
    }
    if ($minutes != 0) {
        $formatted .= "{$minutes}m ";
    }
    $formatted .= "{$seconds}s";
    return $formatted;
}
?>