<?php
/*Rev:26.09.18r0*/

if (!@$argc) {
    die(0);
}
require str_replace('\\', '/', dirname($argv[0])) . '/../wwwdir/init.php';
cli_set_process_title('XtreamCodes[Server Checker]');
$Ed756578679cd59095dfa81f228e8b38 = TMP_DIR . md5(AFFb052ccA396818D81004ff99db49aA() . __FILE__);
BBD9e78Ac32626E138E758E840305A7c($Ed756578679cd59095dfa81f228e8b38);
$signal_receiver_active = intval(trim(shell_exec('ps aux | grep signal_receiver | grep -v grep | wc -l')));
if ($signal_receiver_active == 0) {
    shell_exec(PHP_BIN . ' ' . IPTV_PANEL_DIR . 'tools/signal_receiver.php > /dev/null 2>/dev/null &');
}
$pipe_reader_active = intval(trim(shell_exec('ps aux | grep pipe_reader | grep -v grep | wc -l')));
if ($pipe_reader_active == 0) {
    shell_exec(PHP_BIN . ' ' . IPTV_PANEL_DIR . 'tools/pipe_reader.php > /dev/null 2>/dev/null &');
}
$panel_monitor_active = intval(trim(shell_exec('ps aux | grep panel_monitor | grep -v grep | wc -l')));
if ($panel_monitor_active == 0) {
    shell_exec(PHP_BIN . ' ' . IPTV_PANEL_DIR . 'tools/panel_monitor.php > /dev/null 2>/dev/null &');
}
$watchdog_active = intval(trim(shell_exec('ps aux | grep watchdog_data | grep -v grep | wc -l')));
if ($watchdog_active == 0) {
    shell_exec(PHP_BIN . ' ' . IPTV_PANEL_DIR . 'tools/watchdog_data.php > /dev/null 2>/dev/null &');
}

$watchdog_nss_active = intval(trim(shell_exec('ps aux | grep WatchDogNSS | grep -v grep | wc -l')));
if (is_file(IPTV_PANEL_DIR . 'tools/watchdog_nss.php') && $watchdog_nss_active == 0) {
    shell_exec(PHP_BIN . ' ' . IPTV_PANEL_DIR . 'tools/watchdog_nss.php > /dev/null 2>/dev/null &');
}

if (!file_exists(MOVIES_IMAGES)) {
    mkdir(MOVIES_IMAGES);
}
if (!file_exists(ENIGMA2_PLUGIN_DIR)) {
    mkdir(ENIGMA2_PLUGIN_DIR);
}

/** Estado de servidor */
/** RAM usage */
$free_cmd_available = (int) trim(shell_exec('free | grep -c available'));
if ($free_cmd_available == 0) {
    $ram_total = intval(shell_exec('/usr/bin/free -tk | grep -i Mem: | awk \'{print $2}\''));
    $ram_used = $ram_total - intval(shell_exec('/usr/bin/free -tk | grep -i Mem: | awk \'{print $4+$6+$7}\''));
} else {
    $ram_total = intval(shell_exec('/usr/bin/free -tk | grep -i Mem: | awk \'{print $2}\''));
    $ram_used = $ram_total - intval(shell_exec('/usr/bin/free -tk | grep -i Mem: | awk \'{print $7}\''));
}


// $threads = intval(shell_exec('grep --count ^processor /proc/cpuinfo'));
$cpu_name = trim(shell_exec('cat /proc/cpuinfo | grep \'model name\' | uniq | awk -F: \'{print $2}\''));
$network_interface = a78BF8D35765BE2408C50712cE7a43Ad::$StreamingServers[SERVER_ID]['network_interface'];
$bytes_sent = $bytes_received = $network_interface_speed = NULL;
if (!empty($network_interface)) {
    $network_interface_speed = file_get_contents('/sys/class/net/' . $network_interface . '/speed');
    $network_interface_tx1 = trim(file_get_contents('/sys/class/net/' . $network_interface . '/statistics/tx_bytes'));
    $network_interface_rx1 = trim(file_get_contents('/sys/class/net/' . $network_interface . '/statistics/rx_bytes'));
    sleep(1);
    $network_interface_tx2 = trim(file_get_contents('/sys/class/net/' . $network_interface . '/statistics/tx_bytes'));
    $network_interface_rx2 = trim(file_get_contents('/sys/class/net/' . $network_interface . '/statistics/rx_bytes'));
    /** */
    $bytes_sent = round(($network_interface_tx2 - $network_interface_tx1) / 1024 * 0.0078125, 2);
    $bytes_received = round(($network_interface_rx2 - $network_interface_rx1) / 1024 * 0.0078125, 2);
}
$threadstotal_running_streams = shell_exec('ps ax | grep -v grep | grep ffmpeg | grep -c ' . FFMPEG_PATH);


// CPU hardware
$cpu_cores = (int) shell_exec(
    "lscpu -p=CORE,SOCKET | grep -v '^#' | sort -u | wc -l"
);

$threads = (int) shell_exec(
    "lscpu -p=CPU | grep -v '^#' | wc -l"
);

// CPU usage - primera muestra
$cpu_stat1 = preg_split(
    '/\s+/',
    trim(shell_exec("head -n 1 /proc/stat"))
);

$cpu_total1 = array_sum(array_slice($cpu_stat1, 1));
$cpu_idle1 = (int)$cpu_stat1[4] + (int)$cpu_stat1[5];

// Esperar un segundo
sleep(1);

// CPU usage - segunda muestra
$cpu_stat2 = preg_split(
    '/\s+/',
    trim(shell_exec("head -n 1 /proc/stat"))
);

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


$server_hardware = array(
    'total_ram' => $ram_total,
    'total_used' => $ram_used,
    'cores' => $cpu_cores,
    'threads' => $threads,
    'kernel' => trim(shell_exec('uname -r')),
    'total_running_streams' => $threadstotal_running_streams,
    'cpu_name' => $cpu_name,
    'cpu_usage' => $cpu_usage,
    'network_speed' => $network_interface_speed,
    'bytes_sent' => $bytes_sent,
    'bytes_received' => $bytes_received
);

$whitelist_ips = array_values(array_unique(array_map('trim', explode('
', shell_exec('ip -4 addr | grep -oP \'(?<=inet\\s)\\d+(\\.\\d+){3}\'')))));
$f566700a43ee8e1f0412fe10fbdf03df->query('UPDATE `streaming_servers` SET `server_hardware` = \'%s\',`whitelist_ips` = \'%s\' WHERE `id` = \'%d\'', json_encode($server_hardware), json_encode($whitelist_ips), SERVER_ID);
?>
