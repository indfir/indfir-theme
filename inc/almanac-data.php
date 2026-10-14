<?php
/**
 * Almanac data: national holidays (SKB 3 Menteri), moon phases (computed,
 * WIB), and sky events visible from Indonesia for 2026 and 2027.
 *
 * Holiday sources:
 *  - 2026: SKB Menag No. 1497/2025, Menaker No. 2/2025, MenPANRB No. 5/2025 (19 Sep 2025)
 *  - 2027: SKB Menag No. 1205/2026, Menaker No. 3/2026, MenPANRB No. 2/2026 (15 Sep 2026)
 * Moon phases: geocentric, converted to WIB (UTC+7), rounded to the minute.
 *
 * @package Indfir
 */

defined( 'ABSPATH' ) || exit;

/**
 * Holidays keyed by Y-m-d. Type: 'libur' (hari libur nasional) or 'cuti' (cuti bersama).
 *
 * @return array
 */
function indfir_almanac_holidays() {
	return array(
		// ---- 2026 ---------------------------------------------------------
		'2026-01-01' => array( 'libur', 'Tahun Baru 2026 Masehi' ),
		'2026-01-16' => array( 'libur', 'Isra Mikraj Nabi Muhammad SAW 1447 H' ),
		'2026-02-16' => array( 'cuti', 'Cuti bersama Tahun Baru Imlek' ),
		'2026-02-17' => array( 'libur', 'Tahun Baru Imlek 2577 Kongzili' ),
		'2026-03-18' => array( 'cuti', 'Cuti bersama Hari Suci Nyepi' ),
		'2026-03-19' => array( 'libur', 'Hari Suci Nyepi (Tahun Baru Saka 1948)' ),
		'2026-03-20' => array( 'cuti', 'Cuti bersama Idulfitri 1447 H' ),
		'2026-03-21' => array( 'libur', 'Idulfitri 1447 H' ),
		'2026-03-22' => array( 'libur', 'Idulfitri 1447 H' ),
		'2026-03-23' => array( 'cuti', 'Cuti bersama Idulfitri 1447 H' ),
		'2026-03-24' => array( 'cuti', 'Cuti bersama Idulfitri 1447 H' ),
		'2026-04-03' => array( 'libur', 'Wafat Yesus Kristus' ),
		'2026-04-05' => array( 'libur', 'Kebangkitan Yesus Kristus (Paskah)' ),
		'2026-05-01' => array( 'libur', 'Hari Buruh Internasional' ),
		'2026-05-14' => array( 'libur', 'Kenaikan Yesus Kristus' ),
		'2026-05-15' => array( 'cuti', 'Cuti bersama Kenaikan Yesus Kristus' ),
		'2026-05-27' => array( 'libur', 'Iduladha 1447 H' ),
		'2026-05-28' => array( 'cuti', 'Cuti bersama Iduladha 1447 H' ),
		'2026-05-31' => array( 'libur', 'Hari Raya Waisak 2570 BE' ),
		'2026-06-01' => array( 'libur', 'Hari Lahir Pancasila' ),
		'2026-06-16' => array( 'libur', '1 Muharam Tahun Baru Islam 1448 H' ),
		'2026-08-17' => array( 'libur', 'Proklamasi Kemerdekaan RI' ),
		'2026-08-25' => array( 'libur', 'Maulid Nabi Muhammad SAW' ),
		'2026-12-24' => array( 'cuti', 'Cuti bersama Kelahiran Yesus Kristus' ),
		'2026-12-25' => array( 'libur', 'Kelahiran Yesus Kristus (Natal)' ),

		// ---- 2027 ---------------------------------------------------------
		'2027-01-01' => array( 'libur', 'Tahun Baru 2027 Masehi' ),
		'2027-01-05' => array( 'libur', 'Isra Mikraj Nabi Muhammad SAW 1448 H' ),
		'2027-02-05' => array( 'cuti', 'Cuti bersama Tahun Baru Imlek' ),
		'2027-02-06' => array( 'libur', 'Tahun Baru Imlek 2578 Kongzili' ),
		'2027-03-08' => array( 'libur', 'Hari Suci Nyepi (Tahun Baru Saka 1949)' ),
		'2027-03-09' => array( 'cuti', 'Cuti bersama Idulfitri 1448 H' ),
		'2027-03-10' => array( 'libur', 'Idulfitri 1448 H' ),
		'2027-03-11' => array( 'libur', 'Idulfitri 1448 H' ),
		'2027-03-12' => array( 'cuti', 'Cuti bersama Idulfitri 1448 H' ),
		'2027-03-15' => array( 'cuti', 'Cuti bersama Idulfitri 1448 H' ),
		'2027-03-25' => array( 'cuti', 'Cuti bersama Wafat Yesus Kristus' ),
		'2027-03-26' => array( 'libur', 'Wafat Yesus Kristus' ),
		'2027-03-28' => array( 'libur', 'Kebangkitan Yesus Kristus (Paskah)' ),
		'2027-05-01' => array( 'libur', 'Hari Buruh Internasional' ),
		'2027-05-06' => array( 'libur', 'Kenaikan Yesus Kristus' ),
		'2027-05-17' => array( 'libur', 'Iduladha 1448 H' ),
		'2027-05-18' => array( 'cuti', 'Cuti bersama Iduladha 1448 H' ),
		'2027-05-19' => array( 'cuti', 'Cuti bersama Hari Raya Waisak' ),
		'2027-05-20' => array( 'libur', 'Hari Raya Waisak 2571 BE' ),
		'2027-06-01' => array( 'libur', 'Hari Lahir Pancasila' ),
		'2027-06-06' => array( 'libur', '1 Muharam Tahun Baru Islam 1449 H' ),
		'2027-08-15' => array( 'libur', 'Maulid Nabi Muhammad SAW' ),
		'2027-08-17' => array( 'libur', 'Proklamasi Kemerdekaan RI' ),
		'2027-12-24' => array( 'cuti', 'Cuti bersama Kelahiran Yesus Kristus' ),
		'2027-12-25' => array( 'libur', 'Kelahiran Yesus Kristus (Natal)' ),
		'2027-12-26' => array( 'libur', 'Isra Mikraj Nabi Muhammad SAW 1449 H' ),
	);
}

/**
 * SKB metadata per year.
 *
 * @return array
 */
function indfir_almanac_skb() {
	return array(
		2026 => array(
			'nomor'   => 'SKB Menteri Agama No. 1497/2025, Menteri Ketenagakerjaan No. 2/2025, Menteri PANRB No. 5/2025',
			'tanggal' => 'ditetapkan 19 September 2025',
			'libur'   => 17,
			'cuti'    => 8,
			'url'     => 'https://setneg.go.id/baca/index/inilah_skb_3_menteri_libur_nasional_dan_cuti_bersama_2026',
		),
		2027 => array(
			'nomor'   => 'SKB Menteri Agama No. 1205/2026, Menteri Ketenagakerjaan No. 3/2026, Menteri PANRB No. 2/2026',
			'tanggal' => 'ditetapkan 15 September 2026',
			'libur'   => 18,
			'cuti'    => 8,
			'url'     => 'https://setneg.go.id/baca/index/inilah_skb_3_menteri_libur_nasional_dan_cuti_bersama_2027',
		),
	);
}

/**
 * Moon phases keyed by Y-m-d => array( phase, 'HH:MM' WIB ).
 * Phase codes: new, fq (first quarter), full, lq (last quarter).
 *
 * @return array
 */
function indfir_almanac_moon() {
	return array(
		'2026-01-03' => array( 'full', '17:02' ), '2026-01-10' => array( 'lq', '22:48' ), '2026-01-19' => array( 'new', '02:51' ), '2026-01-26' => array( 'fq', '11:47' ),
		'2026-02-02' => array( 'full', '05:09' ), '2026-02-09' => array( 'lq', '19:43' ), '2026-02-17' => array( 'new', '19:01' ), '2026-02-24' => array( 'fq', '19:27' ),
		'2026-03-03' => array( 'full', '18:37' ), '2026-03-11' => array( 'lq', '16:38' ), '2026-03-19' => array( 'new', '08:23' ), '2026-03-26' => array( 'fq', '02:17' ),
		'2026-04-02' => array( 'full', '09:11' ), '2026-04-10' => array( 'lq', '11:51' ), '2026-04-17' => array( 'new', '18:51' ), '2026-04-24' => array( 'fq', '09:31' ),
		'2026-05-02' => array( 'full', '00:23' ), '2026-05-10' => array( 'lq', '04:10' ), '2026-05-17' => array( 'new', '03:00' ), '2026-05-23' => array( 'fq', '18:10' ), '2026-05-31' => array( 'full', '15:45' ),
		'2026-06-08' => array( 'lq', '17:00' ), '2026-06-15' => array( 'new', '09:54' ), '2026-06-22' => array( 'fq', '04:55' ), '2026-06-30' => array( 'full', '06:56' ),
		'2026-07-08' => array( 'lq', '02:28' ), '2026-07-14' => array( 'new', '16:43' ), '2026-07-21' => array( 'fq', '18:05' ), '2026-07-29' => array( 'full', '21:35' ),
		'2026-08-06' => array( 'lq', '09:21' ), '2026-08-13' => array( 'new', '00:36' ), '2026-08-20' => array( 'fq', '09:46' ), '2026-08-28' => array( 'full', '11:18' ),
		'2026-09-04' => array( 'lq', '14:51' ), '2026-09-11' => array( 'new', '10:26' ), '2026-09-19' => array( 'fq', '03:43' ), '2026-09-26' => array( 'full', '23:48' ),
		'2026-10-03' => array( 'lq', '20:24' ), '2026-10-10' => array( 'new', '22:50' ), '2026-10-18' => array( 'fq', '23:12' ), '2026-10-26' => array( 'full', '11:11' ),
		'2026-11-02' => array( 'lq', '03:28' ), '2026-11-09' => array( 'new', '14:02' ), '2026-11-17' => array( 'fq', '18:47' ), '2026-11-24' => array( 'full', '21:53' ),
		'2026-12-01' => array( 'lq', '13:08' ), '2026-12-09' => array( 'new', '07:51' ), '2026-12-17' => array( 'fq', '12:42' ), '2026-12-24' => array( 'full', '08:28' ), '2026-12-31' => array( 'lq', '01:59' ),

		'2027-01-08' => array( 'new', '03:24' ), '2027-01-16' => array( 'fq', '03:34' ), '2027-01-22' => array( 'full', '19:17' ), '2027-01-29' => array( 'lq', '17:55' ),
		'2027-02-06' => array( 'new', '22:56' ), '2027-02-14' => array( 'fq', '14:58' ), '2027-02-21' => array( 'full', '06:23' ), '2027-02-28' => array( 'lq', '12:16' ),
		'2027-03-08' => array( 'new', '16:29' ), '2027-03-15' => array( 'fq', '23:25' ), '2027-03-22' => array( 'full', '17:43' ), '2027-03-30' => array( 'lq', '07:53' ),
		'2027-04-07' => array( 'new', '06:51' ), '2027-04-14' => array( 'fq', '05:56' ), '2027-04-21' => array( 'full', '05:27' ), '2027-04-29' => array( 'lq', '03:17' ),
		'2027-05-06' => array( 'new', '17:58' ), '2027-05-13' => array( 'fq', '11:43' ), '2027-05-20' => array( 'full', '17:58' ), '2027-05-28' => array( 'lq', '20:57' ),
		'2027-06-05' => array( 'new', '02:40' ), '2027-06-11' => array( 'fq', '17:56' ), '2027-06-19' => array( 'full', '07:44' ), '2027-06-27' => array( 'lq', '11:54' ),
		'2027-07-04' => array( 'new', '10:01' ), '2027-07-11' => array( 'fq', '01:38' ), '2027-07-18' => array( 'full', '22:44' ), '2027-07-26' => array( 'lq', '23:54' ),
		'2027-08-02' => array( 'new', '17:05' ), '2027-08-09' => array( 'fq', '11:54' ), '2027-08-17' => array( 'full', '14:28' ), '2027-08-25' => array( 'lq', '09:27' ),
		'2027-09-01' => array( 'new', '00:41' ), '2027-09-08' => array( 'fq', '01:31' ), '2027-09-16' => array( 'full', '06:03' ), '2027-09-23' => array( 'lq', '17:20' ), '2027-09-30' => array( 'new', '09:35' ),
		'2027-10-07' => array( 'fq', '18:47' ), '2027-10-15' => array( 'full', '20:46' ), '2027-10-23' => array( 'lq', '00:29' ), '2027-10-29' => array( 'new', '20:36' ),
		'2027-11-06' => array( 'fq', '14:59' ), '2027-11-14' => array( 'full', '10:25' ), '2027-11-21' => array( 'lq', '07:48' ), '2027-11-28' => array( 'new', '10:24' ),
		'2027-12-06' => array( 'fq', '12:22' ), '2027-12-13' => array( 'full', '23:08' ), '2027-12-20' => array( 'lq', '16:10' ), '2027-12-28' => array( 'new', '03:12' ),
	);
}

/**
 * Sky events. Each: array( 'Y-m-d', kind, title, note ).
 * Kinds: gerhana, meteor, planet, bulan, konjungsi, okultasi, musim. Days marked in the grid with a dot.
 *
 * @return array
 */
function indfir_almanac_sky() {
	return array(
		// ---- 2026 ---------------------------------------------------------
		array( '2026-01-03', 'bulan', 'Supermoon pertama 2026', 'Purnama dekat perigee, tampak sedikit lebih besar dan terang dari biasanya.' ),
		array( '2026-01-04', 'meteor', 'Puncak Quadrantid', 'Radian jauh di utara dan bulan hampir purnama; dari Indonesia hanya beberapa meteor per jam menjelang subuh.' ),
		array( '2026-01-10', 'planet', 'Jupiter oposisi', 'Titik terdekat dengan Bumi. Terbit saat Matahari terbenam, terlihat sepanjang malam di rasi Gemini.' ),
		array( '2026-03-03', 'gerhana', 'Gerhana Bulan Total', 'Satu-satunya gerhana yang terlihat jelas dari Indonesia pada 2026. Bulan terbit sudah dalam fase total (18.04–19.02 WIB); gerhana berakhir 20.17 WIB. Aman dilihat dengan mata telanjang.' ),
		array( '2026-03-08', 'planet', 'Venus–Saturnus berdampingan', 'Sekitar 1° di ufuk barat sesaat setelah Matahari terbenam. Rendah, butuh horizon bersih.' ),
		array( '2026-03-20', 'musim', 'Ekuinoks Maret', '21.45 WIB. Matahari tepat di atas khatulistiwa; hari tanpa bayangan di Pontianak dan kota-kota di garis ekuator sekitar tanggal ini.' ),
		array( '2026-04-20', 'planet', 'Mars, Saturnus, Merkurius berkumpul', 'Tiga planet dalam radius ~2° rendah di ufuk timur sebelum subuh (20–21 April). Merkurius–Saturnus hanya 0,5°.' ),
		array( '2026-04-23', 'meteor', 'Puncak Lyrid', '~18 meteor/jam. Bulan sabit awal terbenam sebelum tengah malam, langit gelap setelahnya.' ),
		array( '2026-05-07', 'meteor', 'Puncak Eta Aquariid', 'Hujan meteor terbaik untuk lintang Indonesia (debu komet Halley), hingga 50/jam menjelang subuh. Sayangnya bulan cembung tua ikut menerangi langit.' ),
		array( '2026-05-31', 'bulan', 'Blue Moon', 'Purnama kedua dalam bulan Mei (setelah 2 Mei). Bertepatan dengan Hari Raya Waisak.' ),
		array( '2026-06-09', 'planet', 'Konjungsi Venus–Jupiter', 'Dua planet paling terang hanya berjarak 1,6° di barat-barat laut setelah senja. Konjungsi paling mencolok tahun ini.' ),
		array( '2026-06-21', 'musim', 'Solstis Juni', '15.24 WIB. Matahari di titik paling utara; siang terpendek untuk Indonesia bagian selatan.' ),
		array( '2026-07-30', 'meteor', 'Puncak Delta Aquariid Selatan', 'Radian tinggi dari Indonesia, tetapi bulan purnama 29 Juli mencuci langit. Tahun yang buruk.' ),
		array( '2026-08-12', 'gerhana', 'Gerhana Matahari Total (tidak terlihat)', 'Jalur totalitas Greenland–Islandia–Spanyol. Tidak teramati dari Indonesia.' ),
		array( '2026-08-13', 'meteor', 'Puncak Perseid', 'Bulan baru, kondisi langit ideal. Radian di utara, hanya naik ~20–30° dari Indonesia pada jam 03–05 WIB, jadi laju lebih rendah dari brosur luar negeri (~20–40/jam).' ),
		array( '2026-08-15', 'planet', 'Venus elongasi timur maksimum', '46° dari Matahari. Puncak penampakan Venus sebagai "bintang senja" di barat.' ),
		array( '2026-08-28', 'gerhana', 'Gerhana Bulan Sebagian (tidak terlihat)', 'Puncak 11.13 WIB saat Bulan di bawah horizon Indonesia.' ),
		array( '2026-09-23', 'musim', 'Ekuinoks September', '07.05 WIB. Matahari kembali melintasi khatulistiwa menuju selatan.' ),
		array( '2026-10-04', 'planet', 'Saturnus oposisi', 'Terlihat sepanjang malam di rasi Pisces; cincinnya hampir tampak dari sisi karena kemiringan kecil.' ),
		array( '2026-10-22', 'meteor', 'Puncak Orionid', '~20 meteor/jam, cepat dan sering meninggalkan jejak. Bulan cembung awal terbenam sekitar tengah malam.' ),
		array( '2026-11-16', 'planet', 'Konjungsi Mars–Jupiter', 'Berjarak 1,2° di langit timur sebelum tengah malam hingga subuh. Warna jingga Mars kontras dengan Jupiter yang putih.' ),
		array( '2026-11-18', 'meteor', 'Puncak Leonid', '~15 meteor/jam. Bulan setengah terbenam sebelum tengah malam.' ),
		array( '2026-11-24', 'bulan', 'Supermoon', 'Purnama terbesar kedua tahun ini, terbit di timur ~18.00 WIB berdampingan dengan gugus Pleiades.' ),
		array( '2026-12-14', 'meteor', 'Puncak Geminid', 'Hujan meteor paling deras tahun ini (hingga 120/jam pada kondisi ideal). Bulan sabit tua tipis, langit gelap. Radian cukup tinggi dari Indonesia sekitar pukul 01–02 WIB.' ),
		array( '2026-12-22', 'musim', 'Solstis Desember', '03.50 WIB. Matahari paling selatan; siang terpanjang untuk Jawa hingga Nusa Tenggara.' ),
		array( '2026-12-24', 'bulan', 'Supermoon terakhir 2026', 'Purnama 08.28 WIB; malam 23–24 Desember Bulan tampak paling besar tahun ini.' ),


		array( '2026-09-14', 'okultasi', 'Okultasi Venus oleh Bulan sabit', 'Venus menghilang di balik Bulan sabit (12%) rendah di ufuk barat. Sumatra & Kalimantan Barat melihat penuh: Banda Aceh hilang 19.30 muncul 20.41; Medan 19.36 / 20.43; Padang 19.43 / 20.43; Palembang 19.51 / 20.40; Pontianak 19.49 / 20.40 WIB. Jakarta–Bandung: hilang 20.02–20.06 hanya ~1° di atas ufuk, praktis bersamaan dengan Bulan terbenam. Jawa Tengah ke timur: pasangan ini terbenam lebih dulu, tetapi pada senja Bulan dan Venus tampak bergandengan 0,7°.' ),
		array( '2026-11-03', 'okultasi', 'Okultasi Jupiter oleh Bulan', 'Peristiwa terbaik dua tahun ini. Sumatra menikmati langit gelap: Banda Aceh hilang 04.10 muncul 05.20; Medan 04.16 / 05.31; Padang 04.21 / 05.45; Palembang 04.32 / 05.58 WIB. Jakarta & Pontianak: Jupiter hilang 04.41–04.42 di langit masih gelap (Bulan 60° tinggi), muncul kembali 05.57–06.09 saat fajar sudah terang, tetap terlihat dengan binokuler. Jawa Tengah–Timur: hilang 04.50–04.57, muncul setelah Matahari terbit (butuh teleskop). Bali, Sulawesi, NTT: seluruhnya di siang hari. Maluku & Papua: Bulan hanya melintas 0,3–0,5° dari Jupiter tanpa menutupinya.' ),

		// ---- 2027 ---------------------------------------------------------
		array( '2027-01-03', 'planet', 'Venus elongasi barat maksimum', '47° dari Matahari. Puncak "bintang timur" sebelum subuh.' ),
		array( '2027-01-04', 'meteor', 'Puncak Quadrantid', 'Bulan sabit tua tipis, tidak mengganggu. Radian rendah di utara menjelang subuh.' ),
		array( '2027-01-22', 'bulan', 'Supermoon', 'Purnama pertama 2027 dekat perigee.' ),
		array( '2027-02-06', 'gerhana', 'Gerhana Matahari Cincin (tidak terlihat)', 'Jalur di Pasifik selatan, Chili, Argentina. Tidak teramati dari Indonesia.' ),
		array( '2027-02-10', 'planet', 'Jupiter oposisi', 'Terlihat sepanjang malam di rasi Leo.' ),
		array( '2027-02-19', 'planet', 'Mars oposisi', 'Oposisi jauh (~101 juta km), magnitudo sekitar −1,2. Mars tetap jadi "bintang" jingga terang di rasi Leo, dekat Jupiter.' ),
		array( '2027-02-21', 'gerhana', 'Gerhana Bulan Penumbra (samar)', 'Puncak 06.13 WIB saat Bulan hampir terbenam di barat. Peredupan penumbra sangat sulit dilihat mata.' ),
		array( '2027-02-21', 'bulan', 'Supermoon', 'Purnama 06.23 WIB; malam 20–21 Februari.' ),
		array( '2027-03-21', 'musim', 'Ekuinoks Maret', '03.24 WIB. Hari tanpa bayangan di sepanjang garis khatulistiwa sekitar tanggal ini.' ),
		array( '2027-03-31', 'planet', 'Mars–Jupiter berdampingan', 'Sekitar 4° di langit timur setelah senja, keduanya masih terang usai oposisi.' ),
		array( '2027-04-23', 'meteor', 'Puncak Lyrid', 'Bulan purnama 21 April membuat hanya meteor terang yang terlihat.' ),
		array( '2027-05-07', 'meteor', 'Puncak Eta Aquariid', 'Tahun terbaik: bulan baru 6 Mei, langit gelap total. Amati 02.00–05.00 WIB menghadap timur; bisa 40–60 meteor/jam dari lokasi gelap.' ),
		array( '2027-05-08', 'planet', 'Konjungsi Venus–Saturnus', 'Hanya 0,6° di ufuk timur sebelum subuh.' ),
		array( '2027-05-20', 'bulan', 'Blue Moon musiman', 'Purnama ketiga dari empat dalam satu musim astronomis. Bertepatan dengan Hari Raya Waisak.' ),
		array( '2027-06-21', 'musim', 'Solstis Juni', '21.10 WIB.' ),
		array( '2027-07-18', 'gerhana', 'Gerhana Bulan Penumbra (nyaris nihil)', 'Bulan hanya menyentuh tepi penumbra Bumi pukul 23.03 WIB; secara praktis tidak terlihat.' ),
		array( '2027-07-30', 'meteor', 'Puncak Delta Aquariid Selatan', '~20 meteor/jam. Bulan sabit tua terbit lewat tengah malam; kondisi sedang.' ),
		array( '2027-08-02', 'gerhana', 'Gerhana Matahari Total — sebagian tipis di ujung barat', 'Totalitas terlama abad ini (6 m 23 d) melintasi Spanyol, Afrika Utara, Mesir, Arab Saudi. Dari Aceh dan Sumatera Utara piringan Matahari hanya tergigit beberapa persen, rendah di ufuk barat menjelang terbenam. Wilayah lain tidak melihat apa pun. Wajib kacamata gerhana.' ),
		array( '2027-08-13', 'meteor', 'Puncak Perseid', 'Bulan cembung awal terbenam sekitar pukul 01.00 WIB, menyisakan jendela gelap hingga subuh.' ),
		array( '2027-08-17', 'gerhana', 'Gerhana Bulan Penumbra (tidak terlihat)', 'Puncak 14.14 WIB, Bulan di bawah horizon.' ),
		array( '2027-09-23', 'musim', 'Ekuinoks September', '13.01 WIB.' ),
		array( '2027-10-18', 'planet', 'Saturnus oposisi', 'Terlihat sepanjang malam di rasi Pisces.' ),
		array( '2027-10-22', 'meteor', 'Puncak Orionid', 'Bulan setengah tua terbit tengah malam; amati sebelum Bulan tinggi.' ),
		array( '2027-11-18', 'meteor', 'Puncak Leonid', 'Bulan cembung tua terang; tahun yang kurang baik.' ),
		array( '2027-11-25', 'planet', 'Konjungsi Venus–Mars', 'Sangat rapat, ~0,3°, di ufuk barat setelah senja. Mars jauh lebih redup dari Venus, gunakan binokuler.' ),
		array( '2027-12-14', 'meteor', 'Puncak Geminid', 'Bulan purnama 13 Desember menutupi sebagian besar meteor. Hanya bola api yang menembus.' ),
		array( '2027-12-22', 'musim', 'Solstis Desember', '09.41 WIB.' ),

		// Konjungsi Bulan–planet/bintang (≤5°/≤4°) dan planet–planet/bintang, dihitung toposentris dari Jakarta.
		array( '2026-01-04', 'konjungsi', 'Konjungsi Bulan–Jupiter (4,0°)', 'Subuh sekitar 05.14 WIB. Bulan purnama (100%).' ),
		array( '2026-01-06', 'konjungsi', 'Konjungsi Bulan–Regulus (1,0°)', 'Malam sekitar 23.29 WIB. Bulan cembung (86%).' ),
		array( '2026-01-11', 'konjungsi', 'Konjungsi Bulan–Spica (1,5°)', 'Subuh sekitar 04.29 WIB. Bulan setengah (48%).' ),
		array( '2026-01-15', 'konjungsi', 'Konjungsi Bulan–Antares (1,1°)', 'Subuh sekitar 03.14 WIB. Bulan sabit (15%).' ),
		array( '2026-01-23', 'konjungsi', 'Konjungsi Bulan–Saturnus (4,4°)', 'Sore sekitar 18.44 WIB. Bulan sabit (22%).' ),
		array( '2026-01-28', 'konjungsi', 'Konjungsi Bulan–Pleiades (3,7°)', 'Malam sekitar 00.14 WIB. Bulan cembung (67%).' ),
		array( '2026-01-31', 'konjungsi', 'Konjungsi Bulan–Pollux (2,4°)', 'Sore sekitar 19.29 WIB. Bulan purnama (97%).' ),
		array( '2026-02-03', 'konjungsi', 'Konjungsi Bulan–Regulus (3,9°)', 'Subuh sekitar 05.29 WIB. Bulan purnama (99%).' ),
		array( '2026-02-11', 'konjungsi', 'Konjungsi Bulan–Antares (2,5°)', 'Subuh sekitar 05.29 WIB. Bulan sabit tebal (37%).' ),
		array( '2026-02-28', 'konjungsi', 'Konjungsi Bulan–Pollux (3,6°)', 'Subuh sekitar 02.14 WIB. Bulan cembung (84%).' ),
		array( '2026-03-02', 'konjungsi', 'Konjungsi Bulan–Regulus (0,9°)', 'Sore sekitar 18.44 WIB. Bulan purnama (99%).' ),
		array( '2026-03-06', 'konjungsi', 'Konjungsi Bulan–Spica (1,3°)', 'Malam sekitar 21.44 WIB. Bulan cembung (90%).' ),
		array( '2026-03-10', 'konjungsi', 'Konjungsi Bulan–Antares (3,2°)', 'Malam sekitar 23.44 WIB. Bulan setengah (57%).' ),
		array( '2026-03-16', 'planet', 'Konjungsi Merkurius–Mars (3,4°)', 'Paling rapat malam 16, tampak berdekatan beberapa hari di sekitarnya di langit subuh.' ),
		array( '2026-03-18', 'konjungsi', 'Konjungsi Bulan–Mars (2,2°)', 'Subuh sekitar 05.29 WIB. Bulan sabit sangat tipis (2%).' ),
		array( '2026-03-20', 'konjungsi', 'Konjungsi Bulan–Venus (4,7°)', 'Sore sekitar 18.29 WIB. Bulan sabit sangat tipis (3%).' ),
		array( '2026-03-23', 'konjungsi', 'Konjungsi Bulan–Pleiades (2,0°)', 'Sore sekitar 18.29 WIB. Bulan sabit tebal (25%).' ),
		array( '2026-03-26', 'konjungsi', 'Konjungsi Bulan–Jupiter (4,0°)', 'Malam sekitar 23.29 WIB. Bulan cembung (60%).' ),
		array( '2026-03-30', 'konjungsi', 'Konjungsi Bulan–Regulus (0,9°)', 'Subuh sekitar 02.59 WIB. Bulan cembung (89%).' ),
		array( '2026-04-03', 'konjungsi', 'Konjungsi Bulan–Spica (2,8°)', 'Subuh sekitar 05.29 WIB. Bulan purnama (99%).' ),
		array( '2026-04-07', 'konjungsi', 'Konjungsi Bulan–Antares (0,8°)', 'Subuh sekitar 01.29 WIB. Bulan cembung (80%).' ),
		array( '2026-04-16', 'konjungsi', 'Konjungsi Bulan–Mars (3,1°) & Bulan–Saturnus (4,5°)', 'Subuh sekitar 04.59 WIB. Bulan sabit sangat tipis (3%).' ),
		array( '2026-04-23', 'konjungsi', 'Konjungsi Bulan–Pollux (3,1°)', 'Sore sekitar 18.14 WIB. Bulan setengah (43%).' ),
		array( '2026-04-30', 'konjungsi', 'Konjungsi Bulan–Spica (3,0°)', 'Sore sekitar 18.14 WIB. Bulan purnama (98%).' ),
		array( '2026-05-04', 'konjungsi', 'Konjungsi Bulan–Antares (3,0°)', 'Subuh sekitar 05.29 WIB. Bulan purnama (95%).' ),
		array( '2026-05-15', 'konjungsi', 'Konjungsi Bulan–Mars (4,6°)', 'Subuh sekitar 04.29 WIB. Bulan sabit (6%).' ),
		array( '2026-05-20', 'konjungsi', 'Konjungsi Bulan–Jupiter (3,1°) & Bulan–Pollux (4,0°)', 'Sore sekitar 20.59 WIB. Bulan sabit (20%).' ),
		array( '2026-05-23', 'konjungsi', 'Konjungsi Bulan–Regulus (2,1°)', 'Sore sekitar 18.14 WIB. Bulan setengah (50%).' ),
		array( '2026-05-27', 'konjungsi', 'Konjungsi Bulan–Spica (1,6°)', 'Sore sekitar 18.14 WIB. Bulan cembung (86%).' ),
		array( '2026-05-31', 'konjungsi', 'Konjungsi Bulan–Antares (1,9°)', 'Sore sekitar 18.14 WIB. Bulan purnama (100%).' ),
		array( '2026-06-17', 'konjungsi', 'Konjungsi Bulan–Jupiter (2,7°), Venus di atasnya', 'Sore sekitar 18.15 WIB di barat: sabit tipis (8%), Jupiter, dan Venus berjajar. Malam berikutnya Bulan naik mendekati Venus.' ),
		array( '2026-06-19', 'konjungsi', 'Konjungsi Bulan–Regulus (1,3°)', 'Malam sekitar 21.29 WIB. Bulan sabit tebal (26%).' ),
		array( '2026-06-24', 'konjungsi', 'Konjungsi Bulan–Spica (2,8°)', 'Malam sekitar 00.44 WIB. Bulan cembung (68%).' ),
		array( '2026-06-25', 'planet', 'Konjungsi Merkurius–Jupiter (3,7°)', 'Paling rapat malam 25, tampak berdekatan beberapa hari di sekitarnya di langit sore.' ),
		array( '2026-06-27', 'konjungsi', 'Konjungsi Bulan–Antares (0,8°)', 'Malam sekitar 21.44 WIB. Bulan purnama (95%).' ),
		array( '2026-07-10', 'planet', 'Konjungsi Venus–Regulus (1,0°)', 'Paling rapat malam 10, tampak berdekatan beberapa hari di sekitarnya di langit sore.' ),
		array( '2026-07-11', 'konjungsi', 'Konjungsi Bulan–Pleiades (1,2°)', 'Subuh sekitar 04.14 WIB. Bulan sabit (18%).' ),
		array( '2026-07-17', 'konjungsi', 'Konjungsi Bulan–Venus (2,7°)', 'Sore sekitar 20.14 WIB. Bulan sabit (13%).' ),
		array( '2026-07-25', 'konjungsi', 'Konjungsi Bulan–Antares (2,4°)', 'Subuh sekitar 01.44 WIB. Bulan cembung (80%).' ),
		array( '2026-08-11', 'konjungsi', 'Konjungsi Bulan–Pollux (3,3°)', 'Subuh sekitar 04.59 WIB. Bulan sabit (5%).' ),
		array( '2026-08-16', 'konjungsi', 'Konjungsi Bulan–Venus (2,7°)', 'Sore sekitar 18.30 WIB di barat, Bulan sabit (17%), sehari setelah Venus mencapai elongasi maksimum. Pemandangan foto ponsel klasik.' ),
		array( '2026-08-17', 'konjungsi', 'Konjungsi Bulan–Spica (2,6°)', 'Sore sekitar 18.29 WIB. Bulan sabit tebal (25%).' ),
		array( '2026-08-21', 'konjungsi', 'Konjungsi Bulan–Antares (3,5°)', 'Sore sekitar 18.29 WIB. Bulan cembung (63%).' ),
		array( '2026-09-02', 'planet', 'Konjungsi Venus–Spica (1,5°)', 'Paling rapat malam 2, tampak berdekatan beberapa hari di sekitarnya di langit sore.' ),
		array( '2026-09-03', 'konjungsi', 'Konjungsi Bulan–Pleiades (3,7°)', 'Malam sekitar 23.44 WIB. Bulan setengah (57%).' ),
		array( '2026-09-07', 'konjungsi', 'Konjungsi Bulan–Mars (3,5°)', 'Subuh sekitar 02.59 WIB. Bulan sabit (23%).' ),
		array( '2026-09-09', 'konjungsi', 'Konjungsi Bulan–Jupiter (2,9°)', 'Subuh sekitar 04.44 WIB. Bulan sabit (6%).' ),
		array( '2026-09-12', 'konjungsi', 'Konjungsi Bulan–Merkurius (4,7°)', 'Sore sekitar 18.14 WIB. Bulan sabit sangat tipis (2%).' ),
		array( '2026-09-17', 'konjungsi', 'Konjungsi Bulan–Antares (0,7°)', 'Malam sekitar 21.59 WIB. Bulan sabit tebal (38%).' ),
		array( '2026-09-26', 'planet', 'Konjungsi Merkurius–Spica (0,9°)', 'Paling rapat malam 26, tampak berdekatan beberapa hari di sekitarnya di langit sore.' ),
		array( '2026-09-30', 'konjungsi', 'Konjungsi Bulan–Pleiades (1,3°)', 'Malam sekitar 22.59 WIB. Bulan cembung (81%).' ),
		array( '2026-10-05', 'konjungsi', 'Konjungsi Bulan–Mars (4,4°)', 'Subuh sekitar 05.14 WIB. Bulan sabit tebal (35%).' ),
		array( '2026-10-07', 'konjungsi', 'Konjungsi Bulan–Regulus (2,3°)', 'Subuh sekitar 04.59 WIB. Bulan sabit (16%).' ),
		array( '2026-10-12', 'konjungsi', 'Konjungsi Bulan–Venus (3,7°) & Bulan–Merkurius (4,9°)', 'Sore sekitar 18.14 WIB. Bulan sabit (4%).' ),
		array( '2026-10-28', 'konjungsi', 'Konjungsi Bulan–Pleiades (3,3°)', 'Subuh sekitar 04.59 WIB. Bulan purnama (96%).' ),
		array( '2026-10-31', 'konjungsi', 'Konjungsi Bulan–Pollux (3,6°)', 'Malam sekitar 23.44 WIB. Bulan cembung (63%).' ),
		array( '2026-11-03', 'konjungsi', 'Konjungsi Bulan–Mars (3,4°)', 'Subuh sekitar 01.14 WIB. Bulan setengah (40%).' ),
		array( '2026-11-09', 'planet', 'Konjungsi Venus–Spica (1,2°)', 'Paling rapat malam 9, tampak berdekatan beberapa hari di sekitarnya di langit subuh.' ),
		array( '2026-11-11', 'konjungsi', 'Konjungsi Bulan–Antares (2,5°)', 'Sore sekitar 18.14 WIB. Bulan sabit (5%).' ),
		array( '2026-11-24', 'konjungsi', 'Konjungsi Bulan–Pleiades (1,1°)', 'Sore sekitar 18.14 WIB. Bulan purnama (100%).' ),
		array( '2026-11-26', 'planet', 'Konjungsi Mars–Regulus (1,7°)', 'Paling rapat malam 26, tampak berdekatan beberapa hari di sekitarnya di langit subuh.' ),
		array( '2026-11-30', 'konjungsi', 'Konjungsi Bulan–Mars (2,6°) & Bulan–Regulus (2,3°)', 'Malam sekitar 23.59 WIB. Bulan setengah (56%).' ),
		array( '2026-12-05', 'konjungsi', 'Konjungsi Bulan–Spica (2,8°)', 'Subuh sekitar 02.44 WIB. Bulan sabit (16%).' ),
		array( '2026-12-22', 'konjungsi', 'Konjungsi Bulan–Pleiades (3,3°)', 'Subuh sekitar 02.44 WIB. Bulan cembung (92%).' ),
		array( '2026-12-27', 'konjungsi', 'Konjungsi Bulan–Jupiter (0,8°)', 'Malam sekitar 22.14 WIB. Bulan cembung (82%).' ),
		array( '2026-12-28', 'konjungsi', 'Konjungsi Bulan–Regulus (1,3°) & Bulan–Mars (4,7°)', 'Subuh sekitar 05.14 WIB. Bulan cembung (80%).' ),
		array( '2027-01-01', 'konjungsi', 'Konjungsi Bulan–Spica (2,4°)', 'Subuh sekitar 03.44 WIB. Bulan sabit tebal (39%).' ),
		array( '2027-01-05', 'konjungsi', 'Konjungsi Bulan–Antares (2,8°)', 'Subuh sekitar 03.59 WIB. Bulan sabit (8%).' ),
		array( '2027-01-18', 'konjungsi', 'Konjungsi Bulan–Pleiades (2,5°)', 'Sore sekitar 18.44 WIB. Bulan cembung (78%).' ),
		array( '2027-01-24', 'konjungsi', 'Konjungsi Bulan–Jupiter (2,1°) & Bulan–Regulus (3,7°)', 'Subuh sekitar 05.29 WIB. Bulan purnama (97%).' ),
		array( '2027-02-01', 'konjungsi', 'Konjungsi Bulan–Antares (0,6°)', 'Subuh sekitar 04.59 WIB. Bulan sabit tebal (27%).' ),
		array( '2027-02-08', 'konjungsi', 'Konjungsi Bulan–Merkurius (3,2°)', 'Sore sekitar 18.44 WIB. Bulan sabit sangat tipis (3%).' ),
		array( '2027-02-14', 'konjungsi', 'Konjungsi Bulan–Pleiades (1,9°)', 'Malam sekitar 23.14 WIB. Bulan setengah (54%).' ),
		array( '2027-02-21', 'konjungsi', 'Konjungsi Bulan–Regulus (1,6°)', 'Subuh sekitar 04.14 WIB. Bulan purnama (100%).' ),
		array( '2027-02-24', 'konjungsi', 'Konjungsi Bulan–Spica (2,2°)', 'Malam sekitar 21.29 WIB. Bulan cembung (84%).' ),
		array( '2027-03-05', 'konjungsi', 'Konjungsi Bulan–Venus (2,5°)', 'Subuh sekitar 03.59 WIB. Bulan sabit (11%).' ),
		array( '2027-03-06', 'konjungsi', 'Konjungsi Bulan–Merkurius (3,5°)', 'Subuh sekitar 05.29 WIB. Bulan sabit (6%).' ),
		array( '2027-03-19', 'konjungsi', 'Konjungsi Bulan–Jupiter (1,8°) & Bulan–Mars (3,7°)', 'Sore hingga malam di rasi Leo, Bulan cembung (89%); Jupiter dan Mars masih terang usai oposisi Februari.' ),
		array( '2027-03-24', 'konjungsi', 'Konjungsi Bulan–Spica (4,0°)', 'Subuh sekitar 05.29 WIB. Bulan purnama (97%).' ),
		array( '2027-04-04', 'konjungsi', 'Konjungsi Bulan–Venus (3,1°)', 'Subuh sekitar 05.29 WIB. Bulan sabit (10%).' ),
		array( '2027-04-10', 'konjungsi', 'Konjungsi Bulan–Pleiades (3,9°)', 'Sore sekitar 18.29 WIB. Bulan sabit (14%).' ),
		array( '2027-04-15', 'konjungsi', 'Konjungsi Bulan–Jupiter (0,9°)', 'Malam sekitar 21.59 WIB. Bulan cembung (69%).' ),
		array( '2027-04-16', 'konjungsi', 'Konjungsi Bulan–Mars (4,9°) & Bulan–Regulus (1,2°)', 'Malam sekitar 00.59 WIB. Bulan cembung (70%).' ),
		array( '2027-04-20', 'konjungsi', 'Konjungsi Bulan–Spica (2,4°)', 'Sore sekitar 18.14 WIB. Bulan purnama (100%).' ),
		array( '2027-04-24', 'konjungsi', 'Konjungsi Bulan–Antares (1,5°)', 'Subuh sekitar 05.29 WIB. Bulan cembung (90%).' ),
		array( '2027-05-12', 'konjungsi', 'Konjungsi Bulan–Jupiter (4,6°)', 'Malam sekitar 22.59 WIB. Bulan setengah (44%).' ),
		array( '2027-05-13', 'konjungsi', 'Konjungsi Bulan–Mars (3,4°) & Bulan–Regulus (2,6°)', 'Malam sekitar 23.59 WIB. Bulan setengah (56%).' ),
		array( '2027-05-15', 'planet', 'Konjungsi Mars–Regulus (1,2°)', 'Paling rapat malam 15, tampak berdekatan beberapa hari di sekitarnya di langit sore.' ),
		array( '2027-05-18', 'konjungsi', 'Konjungsi Bulan–Spica (3,0°)', 'Subuh sekitar 02.59 WIB. Bulan cembung (93%).' ),
		array( '2027-05-21', 'konjungsi', 'Konjungsi Bulan–Antares (3,0°)', 'Sore sekitar 18.59 WIB. Bulan purnama (99%).' ),
		array( '2027-06-06', 'konjungsi', 'Konjungsi Bulan–Merkurius (3,3°)', 'Sore sekitar 18.14 WIB. Bulan sabit (4%).' ),
		array( '2027-06-09', 'konjungsi', 'Konjungsi Bulan–Jupiter (1,7°)', 'Sore sekitar 18.14 WIB. Bulan sabit tebal (28%).' ),
		array( '2027-06-10', 'konjungsi', 'Konjungsi Bulan–Mars (4,9°)', 'Malam sekitar 22.44 WIB. Bulan setengah (41%).' ),
		array( '2027-07-07', 'konjungsi', 'Konjungsi Bulan–Regulus (2,6°)', 'Sore sekitar 18.14 WIB. Bulan sabit (16%).' ),
		array( '2027-07-15', 'konjungsi', 'Konjungsi Bulan–Antares (1,3°)', 'Subuh sekitar 02.29 WIB. Bulan cembung (87%).' ),
		array( '2027-07-27', 'planet', 'Konjungsi Jupiter–Regulus (0,4°)', 'Paling rapat malam 27, tampak berdekatan beberapa hari di sekitarnya di langit sore.' ),
		array( '2027-07-29', 'konjungsi', 'Konjungsi Bulan–Pleiades (2,5°)', 'Subuh sekitar 02.14 WIB. Bulan sabit tebal (28%).' ),
		array( '2027-08-07', 'konjungsi', 'Konjungsi Bulan–Spica (3,3°)', 'Malam sekitar 21.29 WIB. Bulan sabit tebal (33%).' ),
		array( '2027-08-24', 'planet', 'Konjungsi Mars–Spica (1,9°)', 'Paling rapat malam 24, tampak berdekatan beberapa hari di sekitarnya di langit sore.' ),
		array( '2027-08-25', 'konjungsi', 'Konjungsi Bulan–Pleiades (1,7°)', 'Subuh sekitar 05.29 WIB. Bulan setengah (52%).' ),
		array( '2027-09-07', 'konjungsi', 'Konjungsi Bulan–Antares (0,9°)', 'Sore sekitar 18.14 WIB. Bulan setengah (47%).' ),
		array( '2027-09-21', 'planet', 'Konjungsi Merkurius–Spica (0,3°)', 'Paling rapat malam 21, tampak berdekatan beberapa hari di sekitarnya di langit sore.' ),
		array( '2027-10-01', 'konjungsi', 'Konjungsi Bulan–Spica (3,3°)', 'Sore sekitar 18.14 WIB. Bulan sabit sangat tipis (3%).' ),
		array( '2027-10-03', 'konjungsi', 'Konjungsi Bulan–Mars (4,9°)', 'Sore sekitar 18.14 WIB. Bulan sabit (14%).' ),
		array( '2027-10-04', 'konjungsi', 'Konjungsi Bulan–Antares (2,9°)', 'Sore sekitar 20.59 WIB. Bulan sabit (23%).' ),
		array( '2027-10-11', 'planet', 'Konjungsi Merkurius–Venus (3,8°)', 'Paling rapat malam 11, tampak berdekatan beberapa hari di sekitarnya di langit sore.' ),
		array( '2027-10-18', 'konjungsi', 'Konjungsi Bulan–Pleiades (2,3°)', 'Sore sekitar 20.44 WIB. Bulan cembung (90%).' ),
		array( '2027-10-25', 'konjungsi', 'Konjungsi Bulan–Regulus (1,9°)', 'Subuh sekitar 03.44 WIB. Bulan sabit tebal (27%).' ),
		array( '2027-10-31', 'konjungsi', 'Konjungsi Bulan–Venus (4,7°)', 'Sore sekitar 18.14 WIB. Bulan sabit (4%).' ),
		array( '2027-11-01', 'konjungsi', 'Konjungsi Bulan–Antares (3,6°) & Bulan–Mars (3,8°)', 'Sore sekitar 18.14 WIB. Bulan sabit (10%).' ),
		array( '2027-11-15', 'konjungsi', 'Konjungsi Bulan–Pleiades (1,0°)', 'Subuh sekitar 03.14 WIB. Bulan purnama (99%).' ),
		array( '2027-11-21', 'konjungsi', 'Konjungsi Bulan–Regulus (3,9°)', 'Subuh sekitar 04.59 WIB. Bulan setengah (51%).' ),
		array( '2027-11-23', 'konjungsi', 'Konjungsi Bulan–Jupiter (4,4°)', 'Subuh sekitar 01.59 WIB. Bulan sabit tebal (31%).' ),
		array( '2027-11-25', 'konjungsi', 'Konjungsi Bulan–Spica (2,8°)', 'Subuh sekitar 04.59 WIB. Bulan sabit (12%).' ),
		array( '2027-11-30', 'konjungsi', 'Trio Bulan sabit–Venus–Mars (1,6–1,7°)', 'Sore sekitar 18.30–19.15 WIB, rendah di barat. Sabit 6%, lima hari setelah konjungsi Venus–Mars.' ),
		array( '2027-12-26', 'konjungsi', 'Konjungsi Bulan–Antares (2,4°)', 'Subuh sekitar 04.29 WIB. Bulan sabit (4%).' ),
		array( '2027-12-29', 'konjungsi', 'Konjungsi Bulan–Mars (1,2°)', 'Sore sekitar 18.44 WIB. Bulan sabit sangat tipis (3%).' ),
		array( '2026-09-19', 'bulan', 'International Observe the Moon Night', 'Malam pengamatan Bulan sedunia (NASA), Bulan kuartal pertama—fase terbaik melihat kawah di garis terminator dengan binokuler.' ),
		array( '2027-09-10', 'bulan', 'International Observe the Moon Night', 'Malam pengamatan Bulan sedunia (NASA), Bulan sekitar kuartal pertama.' ),

		array( '2027-03-27', 'okultasi', 'Okultasi Antares — Papua & Maluku', 'Hanya Indonesia timur yang melihatnya: dari Jayapura, Antares hilang 22.05 dan muncul 22.51 WIT saat Bulan (72%) baru setinggi 10° di timur; Ambon: Bulan terbit ~22.30 WIT dengan Antares masih tersembunyi, lalu muncul kembali ~22.58 WIT. Di Jawa dan Sumatra Bulan belum terbit.' ),
		array( '2027-06-17', 'okultasi', 'Okultasi Antares oleh Bulan hampir purnama', 'Terlihat dari Sumatra, Jawa, Bali, dan NTT. Jakarta: Antares hilang 19.51, muncul 21.01; Medan 19.44 / 20.21; Padang 19.40 / 20.38; Surabaya 20.10 / 21.12 WIB; Denpasar 21.17 / 22.22 WITA; Kupang 21.52 / 22.46 WITA. Pontianak, Makassar, Ambon, Papua: hanya berdekatan 0,3° (nyaris menyerempet). Bulan 98% sangat silau, pakai binokuler.' ),
	);
}
