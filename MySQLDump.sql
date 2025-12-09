CREATE TABLE `visits_yandex_geo_reqs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `visit_ip_addr` varchar(20) COLLATE utf8_bin NOT NULL,
  `orig_req_b64` text COLLATE utf8_bin NOT NULL,
  `form_req_b64` text COLLATE utf8_bin,
  `metros_count` tinyint(1) unsigned NOT NULL,
  `date_time` datetime NOT NULL,
  UNIQUE KEY `visits_yandex_api_reqs_pk` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
