<?php defined('BASEPATH') OR exit('No direct script access allowed');

	function hari_id($hari){
		switch ($hari){
		case 'Sunday':
			return "Minggu"; break;
		case 'Monday':
			return "Senin"; break;
		case 'Tuesday':
			return "Selasa"; break;
		case 'Wednesday':
			return "Rabu"; break;
		case 'Thursday':
			return "Kamis"; break;
		case 'Friday':
			return "Jum'at"; break;
		case 'Saturday':
			return "Sabtu"; break;
		}
	}

	function tgl_id($tgl){
		switch ($tgl){
		case '1':
			return "Minggu"; break;
		case '2':
			return "Senin"; break;
		case '3':
			return "Selasa"; break;
		case '4':
			return "Rabu"; break;
		case '5':
			return "Kamis"; break;
		case '6':
			return "Jum'at"; break;
		case '7':
			return "Sabtu"; break;
		}
	}

	function ket_id($ket){
		switch ($ket){
		case 's':
			return "Sakit"; break;
		case 'i':
			return "Ijin"; break;
		case 'a':
			return "Alpa"; break;
		}
	}

	function bulan_id($bulan){
		switch ($bulan){
		case 1:
			return "Januari"; break;
		case 2:
			return "Februari"; break;
		case 3:
			return "Maret"; break;
		case 4:
			return "April"; break;
		case 5:
			return "Mei"; break;
		case 6:
			return "Juni"; break;
		case 7:
			return "Juli"; break;
		case 8:
			return "Agustus"; break;
		case 9:
			return "September"; break;
		case 10:
			return "Oktober"; break;
		case 11:
			return "November"; break;
		case 12:
			return "Desember"; break;
		}
	}

	function th_ajrn(){
		$bulan = date('m');
		$tahun = date('Y');
		if ($bulan < 7)	return ($tahun - 1) .'/'. $tahun;
		else return $tahun .'/'. ($tahun + 1);
	}

	function b_div(){
		return '1073741824';
	}

	function m_div(){
		return '999904';
	}

	function m_pos(){
		return 8;
	}

	function t_out(){
		return 30;
	}

	function id_jum(){
		return 20;
	}

	function id_ruang(){
		return 76;
	}

	function id_mxcron(){
		$var = [
			'a' => 8160, 'b' => 10628, 'c' => 12751, 'd' => 20751, 'e' => 25740,
			'f' => 30575, 'g' => 20622, 'h' => 15118, 'i' => 21780, 'j' => 19236,
		];
		return $var;
	}

	function id_upcron(){
		return 2168;
	}

	function id_mdl(){
		return '/home/ujian/www/moodle';
	}

	function id_info(){
		return '&copy; CBT Administration for Moodle by <b><a target="_blank" href="http://aiocbt.com">All in One CBT</a></b>';
	}


	function id_verr(){
		return 'Ver. 2024-02 rev2';
	}

	function id_serv(){
		return 'aiocbt.com';
	}

	function versione(){
		return '202402r2kgocv';
	}

	function num2char($num){
		switch ($num){
		case '1': return "A"; break; case '2': return "B"; break; case '3': return "C"; break; case '4': return "D"; break; case '5': return "E"; break; 
		case '6': return "F"; break; case '7': return "G"; break; case '8': return "H"; break; case '9': return "I"; break; case '10': return "J"; break; 
		case '11': return "K"; break; case '12': return "L"; break; case '13': return "M"; break; case '14': return "N"; break; case '15': return "O"; break; 
		case '16': return "P"; break; case '17': return "Q"; break; case '18': return "R"; break; case '19': return "S"; break; case '20': return "T"; break; 
		case '21': return "U"; break; case '22': return "V"; break; case '23': return "W"; break; case '24': return "X"; break;	case '25': return "Y"; break; 
		case '26': return "Z"; break; case '27': return "AA"; break; case '28': return "BA"; break; case '29': return "CA"; break; case '30': return "DA"; break; 
		case '31': return "EA"; break; case '32': return "FA"; break; case '33': return "GA"; break; case '34': return "HA"; break; case '35': return "IA"; break; 
		case '36': return "JA"; break; case '37': return "KA"; break; case '38': return "LA"; break; case '39': return "MA"; break; case '40': return "NA"; break; 
		case '41': return "OA"; break; case '42': return "PA"; break; case '43': return "QA"; break; case '44': return "RA"; break;	case '45': return "SA"; break; 
		case '46': return "TA"; break; case '47': return "UA"; break; case '48': return "VA"; break; case '49': return "WA"; break; case '50': return "XA"; break; 
		case '51': return "YA"; break; case '52': return "ZA"; break; case '53': return "AB"; break; case '54': return "BB"; break; case '55': return "CB"; break; 
		case '56': return "DB"; break; case '57': return "EB"; break; case '58': return "FB"; break; case '59': return "GB"; break; case '60': return "HB"; break; 
		case '61': return "IB"; break; case '62': return "JB"; break; case '63': return "KB"; break; case '64': return "LB"; break; case '65': return "MB"; break; 
		case '66': return "NB"; break; case '67': return "OB"; break; case '68': return "PB"; break; case '69': return "QB"; break; case '70': return "RB"; break; 
		case '71': return "SB"; break; case '72': return "TB"; break; case '73': return "UB"; break; case '74': return "VB"; break; case '75': return "WB"; break; 
		case '76': return "XB"; break; case '77': return "YB"; break; case '78': return "ZB"; break; case '79': return "AC"; break; case '80': return "BC"; break; 
		case '81': return "CC"; break; case '82': return "DC"; break; case '83': return "EC"; break; case '84': return "FC"; break; case '85': return "GC"; break; 
		case '86': return "HC"; break; case '87': return "IC"; break; case '88': return "JC"; break; case '89': return "KC"; break; case '90': return "LC"; break; 
		case '91': return "MC"; break; case '92': return "NC"; break; case '93': return "OC"; break; case '94': return "PC"; break; case '95': return "QC"; break; 
		case '96': return "RC"; break; case '97': return "SC"; break; case '98': return "TC"; break; case '99': return "UC"; break; case '100': return "VC"; break; 
		case '101': return "WC"; break; case '102': return "XC"; break; case '103': return "YC"; break; case '104': return "ZC";
		}
	}
