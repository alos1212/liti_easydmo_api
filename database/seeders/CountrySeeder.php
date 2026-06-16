<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            DB::table('country')->truncate();

            DB::table('country')->insert(array (
  0 => 
  array (
    'id' => 1,
    'continent' => 6,
    'name' => 'Colombia',
    'image' => 'co.png',
    'trm' => 0.0,
    'code' => '+57',
    'iso_code' => 'CO',
  ),
  1 => 
  array (
    'id' => 2,
    'continent' => 5,
    'name' => 'Mexico',
    'image' => 'mx.png',
    'trm' => 0.0,
    'code' => '+52',
    'iso_code' => 'MX',
  ),
  2 => 
  array (
    'id' => 4,
    'continent' => 6,
    'name' => 'Peru',
    'image' => 'pe.png',
    'trm' => 0.0,
    'code' => '+51',
    'iso_code' => 'PE',
  ),
  3 => 
  array (
    'id' => 5,
    'continent' => 6,
    'name' => 'Argentina',
    'image' => 'ar.png',
    'trm' => 0.0,
    'code' => '+54',
    'iso_code' => 'AR',
  ),
  4 => 
  array (
    'id' => 6,
    'continent' => 4,
    'name' => 'Estados Unidos',
    'image' => 'us.png',
    'trm' => 0.0,
    'code' => '+1',
    'iso_code' => 'US',
  ),
  5 => 
  array (
    'id' => 7,
    'continent' => 7,
    'name' => 'Afganistán',
    'image' => 'af.png',
    'trm' => 0.0,
    'code' => '+93',
    'iso_code' => 'AF',
  ),
  6 => 
  array (
    'id' => 8,
    'continent' => 2,
    'name' => 'Alemania',
    'image' => 'de.png',
    'trm' => 0.0,
    'code' => '+49',
    'iso_code' => 'DE',
  ),
  7 => 
  array (
    'id' => 9,
    'continent' => 8,
    'name' => 'Australia',
    'image' => 'au.png',
    'trm' => 0.0,
    'code' => '+61',
    'iso_code' => 'AU',
  ),
  8 => 
  array (
    'id' => 10,
    'continent' => 2,
    'name' => 'Austria',
    'image' => 'at.png',
    'trm' => 0.0,
    'code' => '+43',
    'iso_code' => 'AT',
  ),
  9 => 
  array (
    'id' => 11,
    'continent' => 2,
    'name' => 'Bélgica',
    'image' => 'be.png',
    'trm' => 0.0,
    'code' => '+32',
    'iso_code' => 'BE',
  ),
  10 => 
  array (
    'id' => 12,
    'continent' => 7,
    'name' => 'Birmania',
    'image' => 'mm.png',
    'trm' => 0.0,
    'code' => '+95',
    'iso_code' => 'MM',
  ),
  11 => 
  array (
    'id' => 13,
    'continent' => 6,
    'name' => 'Brasil',
    'image' => 'br.png',
    'trm' => 0.0,
    'code' => '+55',
    'iso_code' => 'BR',
  ),
  12 => 
  array (
    'id' => 14,
    'continent' => 4,
    'name' => 'Canadá',
    'image' => 'ca.png',
    'trm' => 0.0,
    'code' => '+001',
    'iso_code' => 'CA',
  ),
  13 => 
  array (
    'id' => 15,
    'continent' => 6,
    'name' => 'Chile',
    'image' => 'cl.png',
    'trm' => 0.0,
    'code' => '+56',
    'iso_code' => 'CL',
  ),
  14 => 
  array (
    'id' => 16,
    'continent' => 7,
    'name' => 'China',
    'image' => 'cn.png',
    'trm' => 0.0,
    'code' => '+86',
    'iso_code' => 'CN',
  ),
  15 => 
  array (
    'id' => 17,
    'continent' => 2,
    'name' => 'Ciudad del Vaticano',
    'image' => 'va.png',
    'trm' => 0.0,
    'code' => '+39',
    'iso_code' => 'VA',
  ),
  16 => 
  array (
    'id' => 18,
    'continent' => 7,
    'name' => 'Corea del Sur',
    'image' => 'kr.png',
    'trm' => 0.0,
    'code' => '+82',
    'iso_code' => 'KR',
  ),
  17 => 
  array (
    'id' => 19,
    'continent' => 5,
    'name' => 'Cuba',
    'image' => 'cu.png',
    'trm' => 0.0,
    'code' => '+53',
    'iso_code' => 'CU',
  ),
  18 => 
  array (
    'id' => 20,
    'continent' => 2,
    'name' => 'Dinamarca',
    'image' => 'dk.png',
    'trm' => 0.0,
    'code' => '+45',
    'iso_code' => 'DK',
  ),
  19 => 
  array (
    'id' => 21,
    'continent' => 3,
    'name' => 'Egipto',
    'image' => 'eg.png',
    'trm' => 0.0,
    'code' => '+20',
    'iso_code' => 'EG',
  ),
  20 => 
  array (
    'id' => 22,
    'continent' => 2,
    'name' => 'España',
    'image' => 'es.png',
    'trm' => 0.0,
    'code' => '+34',
    'iso_code' => 'ES',
  ),
  21 => 
  array (
    'id' => 23,
    'continent' => 7,
    'name' => 'Filipinas',
    'image' => 'ph.png',
    'trm' => 0.0,
    'code' => '+63',
    'iso_code' => 'PH',
  ),
  22 => 
  array (
    'id' => 24,
    'continent' => 2,
    'name' => 'Francia',
    'image' => 'fr.png',
    'trm' => 0.0,
    'code' => '+33',
    'iso_code' => 'FR',
  ),
  23 => 
  array (
    'id' => 25,
    'continent' => 2,
    'name' => 'Grecia',
    'image' => 'gr.png',
    'trm' => 0.0,
    'code' => '+30',
    'iso_code' => 'GR',
  ),
  24 => 
  array (
    'id' => 29,
    'continent' => 2,
    'name' => 'Hungría',
    'image' => 'hu.png',
    'trm' => 0.0,
    'code' => '+36',
    'iso_code' => 'HU',
  ),
  25 => 
  array (
    'id' => 30,
    'continent' => 7,
    'name' => 'India',
    'image' => 'in.png',
    'trm' => 0.0,
    'code' => '+91',
    'iso_code' => 'IN',
  ),
  26 => 
  array (
    'id' => 31,
    'continent' => 7,
    'name' => 'Indonesia',
    'image' => 'id.png',
    'trm' => 0.0,
    'code' => '+62',
    'iso_code' => 'ID',
  ),
  27 => 
  array (
    'id' => 32,
    'continent' => 7,
    'name' => 'Irán',
    'image' => 'ir.png',
    'trm' => 0.0,
    'code' => '+98',
    'iso_code' => 'IR',
  ),
  28 => 
  array (
    'id' => 37,
    'continent' => 8,
    'name' => 'Islas Cocos (Keeling)',
    'image' => 'cc.png',
    'trm' => 0.0,
    'code' => '+61',
    'iso_code' => 'CC',
  ),
  29 => 
  array (
    'id' => 42,
    'continent' => 2,
    'name' => 'Italia',
    'image' => 'it.png',
    'trm' => 0.0,
    'code' => '+39',
    'iso_code' => 'IT',
  ),
  30 => 
  array (
    'id' => 43,
    'continent' => 7,
    'name' => 'Japón',
    'image' => 'jp.png',
    'trm' => 0.0,
    'code' => '+81',
    'iso_code' => 'JP',
  ),
  31 => 
  array (
    'id' => 45,
    'continent' => 7,
    'name' => 'Kazajistán',
    'image' => 'kz.png',
    'trm' => 0.0,
    'code' => '+7',
    'iso_code' => 'KZ',
  ),
  32 => 
  array (
    'id' => 46,
    'continent' => 7,
    'name' => 'Malasia',
    'image' => 'my.png',
    'trm' => 0.0,
    'code' => '+60',
    'iso_code' => 'MY',
  ),
  33 => 
  array (
    'id' => 48,
    'continent' => 2,
    'name' => 'Noruega',
    'image' => 'no.png',
    'trm' => 0.0,
    'code' => '+47',
    'iso_code' => 'NO',
  ),
  34 => 
  array (
    'id' => 49,
    'continent' => 8,
    'name' => 'Nueva Zelanda',
    'image' => 'nz.png',
    'trm' => 0.0,
    'code' => '+64',
    'iso_code' => 'NZ',
  ),
  35 => 
  array (
    'id' => 50,
    'continent' => 2,
    'name' => 'Países Bajos',
    'image' => 'nl.png',
    'trm' => 0.0,
    'code' => '+31',
    'iso_code' => 'NL',
  ),
  36 => 
  array (
    'id' => 51,
    'continent' => 7,
    'name' => 'Pakistán',
    'image' => 'pk.png',
    'trm' => 0.0,
    'code' => '+92',
    'iso_code' => 'PK',
  ),
  37 => 
  array (
    'id' => 52,
    'continent' => 7,
    'name' => 'Palestina',
    'image' => 'ps.png',
    'trm' => 0.0,
    'code' => '+970',
    'iso_code' => 'PS',
  ),
  38 => 
  array (
    'id' => 53,
    'continent' => 2,
    'name' => 'Polonia',
    'image' => 'pl.png',
    'trm' => 0.0,
    'code' => '+48',
    'iso_code' => 'PL',
  ),
  39 => 
  array (
    'id' => 54,
    'continent' => 5,
    'name' => 'Puerto Rico',
    'image' => 'pr.png',
    'trm' => 0.0,
    'code' => '+1',
    'iso_code' => 'PR',
  ),
  40 => 
  array (
    'id' => 55,
    'continent' => 2,
    'name' => 'Reino Unido',
    'image' => 'gb.png',
    'trm' => 0.0,
    'code' => '+44',
    'iso_code' => 'GB',
  ),
  41 => 
  array (
    'id' => 57,
    'continent' => 2,
    'name' => 'Rumanía',
    'image' => 'ro.png',
    'trm' => 0.0,
    'code' => '+40',
    'iso_code' => 'RO',
  ),
  42 => 
  array (
    'id' => 58,
    'continent' => 7,
    'name' => 'Rusia',
    'image' => 'ru.png',
    'trm' => 0.0,
    'code' => '+7',
    'iso_code' => 'RU',
  ),
  43 => 
  array (
    'id' => 60,
    'continent' => 7,
    'name' => 'Singapur',
    'image' => 'sg.png',
    'trm' => 0.0,
    'code' => '+65',
    'iso_code' => 'SG',
  ),
  44 => 
  array (
    'id' => 61,
    'continent' => 7,
    'name' => 'Sri lanka',
    'image' => 'lk.png',
    'trm' => 0.0,
    'code' => '+94',
    'iso_code' => 'LK',
  ),
  45 => 
  array (
    'id' => 62,
    'continent' => 3,
    'name' => 'Sud&aacute;frica',
    'image' => 'za.png',
    'trm' => 0.0,
    'code' => '+27',
    'iso_code' => 'ZA',
  ),
  46 => 
  array (
    'id' => 63,
    'continent' => 2,
    'name' => 'Suecia',
    'image' => 'se.png',
    'trm' => 0.0,
    'code' => '+46',
    'iso_code' => 'SE',
  ),
  47 => 
  array (
    'id' => 64,
    'continent' => 2,
    'name' => 'Suiza',
    'image' => 'ch.png',
    'trm' => 0.0,
    'code' => '+41',
    'iso_code' => 'CH',
  ),
  48 => 
  array (
    'id' => 66,
    'continent' => 7,
    'name' => 'Tailandia',
    'image' => 'th.png',
    'trm' => 0.0,
    'code' => '+66',
    'iso_code' => 'TH',
  ),
  49 => 
  array (
    'id' => 69,
    'continent' => 2,
    'name' => 'Turquía',
    'image' => 'tr.png',
    'trm' => 0.0,
    'code' => '+90',
    'iso_code' => 'TR',
  ),
  50 => 
  array (
    'id' => 70,
    'continent' => 6,
    'name' => 'Venezuela',
    'image' => 've.png',
    'trm' => 0.0,
    'code' => '+58',
    'iso_code' => 'VE',
  ),
  51 => 
  array (
    'id' => 71,
    'continent' => 7,
    'name' => 'Vietnam',
    'image' => 'vn.png',
    'trm' => 0.0,
    'code' => '+84',
    'iso_code' => 'VN',
  ),
  52 => 
  array (
    'id' => 72,
    'continent' => 2,
    'name' => 'Albania',
    'image' => 'al.png',
    'trm' => 0.0,
    'code' => '+355',
    'iso_code' => 'AL',
  ),
  53 => 
  array (
    'id' => 73,
    'continent' => 3,
    'name' => 'Argelia',
    'image' => 'dz.png',
    'trm' => 0.0,
    'code' => '+213',
    'iso_code' => 'DZ',
  ),
  54 => 
  array (
    'id' => 74,
    'continent' => 2,
    'name' => 'Andorra',
    'image' => 'ad.png',
    'trm' => 0.0,
    'code' => '+376',
    'iso_code' => 'AD',
  ),
  55 => 
  array (
    'id' => 75,
    'continent' => 3,
    'name' => 'Angola',
    'image' => 'ao.png',
    'trm' => 0.0,
    'code' => '+244',
    'iso_code' => 'AO',
  ),
  56 => 
  array (
    'id' => 78,
    'continent' => 5,
    'name' => 'Antigua y Barbuda',
    'image' => 'ag.png',
    'trm' => 0.0,
    'code' => '+1268',
    'iso_code' => 'AG',
  ),
  57 => 
  array (
    'id' => 80,
    'continent' => 7,
    'name' => 'Arabia Saudita',
    'image' => 'sa.png',
    'trm' => 0.0,
    'code' => '+966',
    'iso_code' => 'SA',
  ),
  58 => 
  array (
    'id' => 81,
    'continent' => 7,
    'name' => 'Armenia',
    'image' => 'am.png',
    'trm' => 0.0,
    'code' => '+374',
    'iso_code' => 'AM',
  ),
  59 => 
  array (
    'id' => 82,
    'continent' => 5,
    'name' => 'Aruba',
    'image' => 'aw.png',
    'trm' => 0.0,
    'code' => '+297',
    'iso_code' => 'AW',
  ),
  60 => 
  array (
    'id' => 83,
    'continent' => 7,
    'name' => 'Azerbayán',
    'image' => 'az.png',
    'trm' => 0.0,
    'code' => '+994',
    'iso_code' => 'AZ',
  ),
  61 => 
  array (
    'id' => 84,
    'continent' => 5,
    'name' => 'Bahamas',
    'image' => 'bs.png',
    'trm' => 0.0,
    'code' => '+1242',
    'iso_code' => 'BS',
  ),
  62 => 
  array (
    'id' => 85,
    'continent' => 7,
    'name' => 'Bahrein',
    'image' => 'bh.png',
    'trm' => 0.0,
    'code' => '+973',
    'iso_code' => 'BH',
  ),
  63 => 
  array (
    'id' => 86,
    'continent' => 7,
    'name' => 'Bangladesh',
    'image' => 'bd.png',
    'trm' => 0.0,
    'code' => '+880',
    'iso_code' => 'BD',
  ),
  64 => 
  array (
    'id' => 87,
    'continent' => 5,
    'name' => 'Barbados',
    'image' => 'bb.png',
    'trm' => 0.0,
    'code' => '+1246',
    'iso_code' => 'BB',
  ),
  65 => 
  array (
    'id' => 88,
    'continent' => 5,
    'name' => 'Belice',
    'image' => 'bz.png',
    'trm' => 0.0,
    'code' => '+501',
    'iso_code' => 'BZ',
  ),
  66 => 
  array (
    'id' => 89,
    'continent' => 3,
    'name' => 'Benín',
    'image' => 'bj.png',
    'trm' => 0.0,
    'code' => '+229',
    'iso_code' => 'BJ',
  ),
  67 => 
  array (
    'id' => 90,
    'continent' => 7,
    'name' => 'Bhután',
    'image' => 'bt.png',
    'trm' => 0.0,
    'code' => '+975',
    'iso_code' => 'BT',
  ),
  68 => 
  array (
    'id' => 91,
    'continent' => 2,
    'name' => 'Bielorrusia',
    'image' => 'by.png',
    'trm' => 0.0,
    'code' => '+375',
    'iso_code' => 'BY',
  ),
  69 => 
  array (
    'id' => 92,
    'continent' => 6,
    'name' => 'Bolivia',
    'image' => 'bo.png',
    'trm' => 0.0,
    'code' => '+591',
    'iso_code' => 'BO',
  ),
  70 => 
  array (
    'id' => 93,
    'continent' => 2,
    'name' => 'Bosnia y Herzegovina',
    'image' => 'ba.png',
    'trm' => 0.0,
    'code' => '+387',
    'iso_code' => 'BA',
  ),
  71 => 
  array (
    'id' => 94,
    'continent' => 3,
    'name' => 'Botsuana',
    'image' => 'bw.png',
    'trm' => 0.0,
    'code' => '+267',
    'iso_code' => 'BW',
  ),
  72 => 
  array (
    'id' => 95,
    'continent' => 7,
    'name' => 'Brunéi',
    'image' => 'bn.png',
    'trm' => 0.0,
    'code' => '+673',
    'iso_code' => 'BN',
  ),
  73 => 
  array (
    'id' => 96,
    'continent' => 2,
    'name' => 'Bulgaria',
    'image' => 'bg.png',
    'trm' => 0.0,
    'code' => '+359',
    'iso_code' => 'BG',
  ),
  74 => 
  array (
    'id' => 97,
    'continent' => 3,
    'name' => 'Burkina Faso',
    'image' => 'bf.png',
    'trm' => 0.0,
    'code' => '+226',
    'iso_code' => 'BF',
  ),
  75 => 
  array (
    'id' => 98,
    'continent' => 3,
    'name' => 'Burundi',
    'image' => 'bi.png',
    'trm' => 0.0,
    'code' => '+257',
    'iso_code' => 'BI',
  ),
  76 => 
  array (
    'id' => 99,
    'continent' => 3,
    'name' => 'Cabo Verde',
    'image' => 'cv.png',
    'trm' => 0.0,
    'code' => '+238',
    'iso_code' => 'CV',
  ),
  77 => 
  array (
    'id' => 100,
    'continent' => 7,
    'name' => 'Camboya',
    'image' => 'kh.png',
    'trm' => 0.0,
    'code' => '+855',
    'iso_code' => 'KH',
  ),
  78 => 
  array (
    'id' => 101,
    'continent' => 3,
    'name' => 'Camerún',
    'image' => 'cm.png',
    'trm' => 0.0,
    'code' => '+237',
    'iso_code' => 'CM',
  ),
  79 => 
  array (
    'id' => 102,
    'continent' => 3,
    'name' => 'Chad',
    'image' => 'td.png',
    'trm' => 0.0,
    'code' => '+235',
    'iso_code' => 'TD',
  ),
  80 => 
  array (
    'id' => 103,
    'continent' => 2,
    'name' => 'Chipre',
    'image' => 'cy.png',
    'trm' => 0.0,
    'code' => '+357',
    'iso_code' => 'CY',
  ),
  81 => 
  array (
    'id' => 104,
    'continent' => 3,
    'name' => 'Comoras',
    'image' => 'km.png',
    'trm' => 0.0,
    'code' => '+269',
    'iso_code' => 'KM',
  ),
  82 => 
  array (
    'id' => 105,
    'continent' => 3,
    'name' => 'Congo',
    'image' => 'cg.png',
    'trm' => 0.0,
    'code' => '+242',
    'iso_code' => 'CG',
  ),
  83 => 
  array (
    'id' => 106,
    'continent' => 3,
    'name' => 'Congo',
    'image' => 'cd.png',
    'trm' => 0.0,
    'code' => '+243',
    'iso_code' => 'CD',
  ),
  84 => 
  array (
    'id' => 107,
    'continent' => 7,
    'name' => 'Corea del Norte',
    'image' => 'kp.png',
    'trm' => 0.0,
    'code' => '+850',
    'iso_code' => 'KP',
  ),
  85 => 
  array (
    'id' => 108,
    'continent' => 3,
    'name' => 'Costa de Marfil',
    'image' => 'ci.png',
    'trm' => 0.0,
    'code' => '+225',
    'iso_code' => 'CI',
  ),
  86 => 
  array (
    'id' => 109,
    'continent' => 5,
    'name' => 'Costa Rica',
    'image' => 'cr.png',
    'trm' => 0.0,
    'code' => '+506',
    'iso_code' => 'CR',
  ),
  87 => 
  array (
    'id' => 110,
    'continent' => 2,
    'name' => 'Croacia',
    'image' => 'hr.png',
    'trm' => 0.0,
    'code' => '+385',
    'iso_code' => 'HR',
  ),
  88 => 
  array (
    'id' => 111,
    'continent' => 5,
    'name' => 'Dominica',
    'image' => 'dm.png',
    'trm' => 0.0,
    'code' => '+1767',
    'iso_code' => 'DM',
  ),
  89 => 
  array (
    'id' => 112,
    'continent' => 6,
    'name' => 'Ecuador',
    'image' => 'ec.png',
    'trm' => 0.0,
    'code' => '+593',
    'iso_code' => 'EC',
  ),
  90 => 
  array (
    'id' => 113,
    'continent' => 5,
    'name' => 'El Salvador',
    'image' => 'sv.png',
    'trm' => 0.0,
    'code' => '+503',
    'iso_code' => 'SV',
  ),
  91 => 
  array (
    'id' => 114,
    'continent' => 7,
    'name' => 'Emiratos Árabes Unidos',
    'image' => 'ae.png',
    'trm' => 0.0,
    'code' => '+971',
    'iso_code' => 'AE',
  ),
  92 => 
  array (
    'id' => 115,
    'continent' => 3,
    'name' => 'Eritrea',
    'image' => 'er.png',
    'trm' => 0.0,
    'code' => '+291',
    'iso_code' => 'ER',
  ),
  93 => 
  array (
    'id' => 116,
    'continent' => 2,
    'name' => 'Eslovaquia',
    'image' => 'sk.png',
    'trm' => 0.0,
    'code' => '+421',
    'iso_code' => 'SK',
  ),
  94 => 
  array (
    'id' => 117,
    'continent' => 2,
    'name' => 'Eslovenia',
    'image' => 'si.png',
    'trm' => 0.0,
    'code' => '+386',
    'iso_code' => 'SI',
  ),
  95 => 
  array (
    'id' => 118,
    'continent' => 2,
    'name' => 'Estonia',
    'image' => 'ee.png',
    'trm' => 0.0,
    'code' => '+372',
    'iso_code' => 'EE',
  ),
  96 => 
  array (
    'id' => 119,
    'continent' => 3,
    'name' => 'Etiopía',
    'image' => 'et.png',
    'trm' => 0.0,
    'code' => '+251',
    'iso_code' => 'ET',
  ),
  97 => 
  array (
    'id' => 120,
    'continent' => 2,
    'name' => 'Finlandia',
    'image' => 'fi.png',
    'trm' => 0.0,
    'code' => '+358',
    'iso_code' => 'FI',
  ),
  98 => 
  array (
    'id' => 121,
    'continent' => 8,
    'name' => 'Fiyi',
    'image' => 'fj.png',
    'trm' => 0.0,
    'code' => '+679',
    'iso_code' => 'FJ',
  ),
  99 => 
  array (
    'id' => 122,
    'continent' => 3,
    'name' => 'Gabón',
    'image' => 'ga.png',
    'trm' => 0.0,
    'code' => '+241',
    'iso_code' => 'GA',
  ),
  100 => 
  array (
    'id' => 123,
    'continent' => 3,
    'name' => 'Gambia',
    'image' => 'gm.png',
    'trm' => 0.0,
    'code' => '+220',
    'iso_code' => 'GM',
  ),
  101 => 
  array (
    'id' => 124,
    'continent' => 2,
    'name' => 'Georgia',
    'image' => 'ge.png',
    'trm' => 0.0,
    'code' => '+995',
    'iso_code' => 'GE',
  ),
  102 => 
  array (
    'id' => 125,
    'continent' => 3,
    'name' => 'Ghana',
    'image' => 'gh.png',
    'trm' => 0.0,
    'code' => '+233',
    'iso_code' => 'GH',
  ),
  103 => 
  array (
    'id' => 126,
    'continent' => 2,
    'name' => 'Gibraltar',
    'image' => 'gi.png',
    'trm' => 0.0,
    'code' => '+350',
    'iso_code' => 'GI',
  ),
  104 => 
  array (
    'id' => 127,
    'continent' => 5,
    'name' => 'Granada',
    'image' => 'gd.png',
    'trm' => 0.0,
    'code' => '+1473',
    'iso_code' => 'GD',
  ),
  105 => 
  array (
    'id' => 128,
    'continent' => 4,
    'name' => 'Groenlandia',
    'image' => 'gl.png',
    'trm' => 0.0,
    'code' => '+299',
    'iso_code' => 'GL',
  ),
  106 => 
  array (
    'id' => 129,
    'continent' => 8,
    'name' => 'Guam',
    'image' => 'gu.png',
    'trm' => 0.0,
    'code' => '+1671',
    'iso_code' => 'GU',
  ),
  107 => 
  array (
    'id' => 130,
    'continent' => 5,
    'name' => 'Guatemala',
    'image' => 'gt.png',
    'trm' => 0.0,
    'code' => '+502',
    'iso_code' => 'GT',
  ),
  108 => 
  array (
    'id' => 131,
    'continent' => 3,
    'name' => 'Guinea',
    'image' => 'gn.png',
    'trm' => 0.0,
    'code' => '+224',
    'iso_code' => 'GN',
  ),
  109 => 
  array (
    'id' => 132,
    'continent' => 3,
    'name' => 'Guinea Ecuatorial',
    'image' => 'gq.png',
    'trm' => 0.0,
    'code' => '+240',
    'iso_code' => 'GQ',
  ),
  110 => 
  array (
    'id' => 133,
    'continent' => 3,
    'name' => 'Guinea-Bissau',
    'image' => 'gw.png',
    'trm' => 0.0,
    'code' => '+245',
    'iso_code' => 'GW',
  ),
  111 => 
  array (
    'id' => 134,
    'continent' => 6,
    'name' => 'Guyana',
    'image' => 'gy.png',
    'trm' => 0.0,
    'code' => '+592',
    'iso_code' => 'GY',
  ),
  112 => 
  array (
    'id' => 135,
    'continent' => 5,
    'name' => 'Haití',
    'image' => 'ht.png',
    'trm' => 0.0,
    'code' => '+509',
    'iso_code' => 'HT',
  ),
  113 => 
  array (
    'id' => 136,
    'continent' => 5,
    'name' => 'Honduras',
    'image' => 'hn.png',
    'trm' => 0.0,
    'code' => '+504',
    'iso_code' => 'HN',
  ),
  114 => 
  array (
    'id' => 137,
    'continent' => 7,
    'name' => 'Hong kong',
    'image' => 'hk.png',
    'trm' => 0.0,
    'code' => '+852',
    'iso_code' => 'HK',
  ),
  115 => 
  array (
    'id' => 138,
    'continent' => 7,
    'name' => 'Irak',
    'image' => 'iq.png',
    'trm' => 0.0,
    'code' => '+964',
    'iso_code' => 'IQ',
  ),
  116 => 
  array (
    'id' => 139,
    'continent' => 2,
    'name' => 'Irlanda',
    'image' => 'ie.png',
    'trm' => 0.0,
    'code' => '+353',
    'iso_code' => 'IE',
  ),
  117 => 
  array (
    'id' => 140,
    'continent' => 2,
    'name' => 'Islandia',
    'image' => 'is.png',
    'trm' => 0.0,
    'code' => '+354',
    'iso_code' => 'IS',
  ),
  118 => 
  array (
    'id' => 141,
    'continent' => 4,
    'name' => 'Islas Bermudas',
    'image' => 'bm.png',
    'trm' => 0.0,
    'code' => '+1441',
    'iso_code' => 'BM',
  ),
  119 => 
  array (
    'id' => 142,
    'continent' => 5,
    'name' => 'Islas Caimán',
    'image' => 'ky.png',
    'trm' => 0.0,
    'code' => '+1345',
    'iso_code' => 'KY',
  ),
  120 => 
  array (
    'id' => 143,
    'continent' => 8,
    'name' => 'Islas Cook',
    'image' => 'ck.png',
    'trm' => 0.0,
    'code' => '+682',
    'iso_code' => 'CK',
  ),
  121 => 
  array (
    'id' => 144,
    'continent' => 2,
    'name' => 'Islas Feroe',
    'image' => 'fo.png',
    'trm' => 0.0,
    'code' => '+298',
    'iso_code' => 'FO',
  ),
  122 => 
  array (
    'id' => 145,
    'continent' => 8,
    'name' => 'Islas Maldivas',
    'image' => 'mv.png',
    'trm' => 0.0,
    'code' => '+960',
    'iso_code' => 'MV',
  ),
  123 => 
  array (
    'id' => 146,
    'continent' => 6,
    'name' => 'Islas Malvinas',
    'image' => 'fk.png',
    'trm' => 0.0,
    'code' => '+500',
    'iso_code' => 'FK',
  ),
  124 => 
  array (
    'id' => 147,
    'continent' => 8,
    'name' => 'Islas Marianas del Norte',
    'image' => 'mp.png',
    'trm' => 0.0,
    'code' => '+1670',
    'iso_code' => 'MP',
  ),
  125 => 
  array (
    'id' => 148,
    'continent' => 8,
    'name' => 'Islas Marshall',
    'image' => 'mh.png',
    'trm' => 0.0,
    'code' => '+692',
    'iso_code' => 'MH',
  ),
  126 => 
  array (
    'id' => 149,
    'continent' => 8,
    'name' => 'Islas Pitcairn',
    'image' => 'pn.png',
    'trm' => 0.0,
    'code' => '+870',
    'iso_code' => 'PN',
  ),
  127 => 
  array (
    'id' => 150,
    'continent' => 8,
    'name' => 'Islas Salomón',
    'image' => 'sb.png',
    'trm' => 0.0,
    'code' => '+677',
    'iso_code' => 'SB',
  ),
  128 => 
  array (
    'id' => 151,
    'continent' => 5,
    'name' => 'Islas Turcas y Caicos',
    'image' => 'tc.png',
    'trm' => 0.0,
    'code' => '+1649',
    'iso_code' => 'TC',
  ),
  129 => 
  array (
    'id' => 152,
    'continent' => 5,
    'name' => 'Islas Vírgenes Británicas',
    'image' => 'vg.png',
    'trm' => 0.0,
    'code' => '+1284',
    'iso_code' => 'VG',
  ),
  130 => 
  array (
    'id' => 153,
    'continent' => 5,
    'name' => 'Islas Vírgenes de los Estados Unidos',
    'image' => 'vi.png',
    'trm' => 0.0,
    'code' => '+1340',
    'iso_code' => 'VI',
  ),
  131 => 
  array (
    'id' => 154,
    'continent' => 7,
    'name' => 'Israel',
    'image' => 'il.png',
    'trm' => 0.0,
    'code' => '+972',
    'iso_code' => 'IL',
  ),
  132 => 
  array (
    'id' => 155,
    'continent' => 5,
    'name' => 'Jamaica',
    'image' => 'jm.png',
    'trm' => 0.0,
    'code' => '+1876',
    'iso_code' => 'JM',
  ),
  133 => 
  array (
    'id' => 156,
    'continent' => 7,
    'name' => 'Jordania',
    'image' => 'jo.png',
    'trm' => 0.0,
    'code' => '+962',
    'iso_code' => 'JO',
  ),
  134 => 
  array (
    'id' => 157,
    'continent' => 3,
    'name' => 'Kenia',
    'image' => 'ke.png',
    'trm' => 0.0,
    'code' => '+254',
    'iso_code' => 'KE',
  ),
  135 => 
  array (
    'id' => 158,
    'continent' => 7,
    'name' => 'Kirgizstán',
    'image' => 'kg.png',
    'trm' => 0.0,
    'code' => '+996',
    'iso_code' => 'KG',
  ),
  136 => 
  array (
    'id' => 159,
    'continent' => 8,
    'name' => 'Kiribati',
    'image' => 'ki.png',
    'trm' => 0.0,
    'code' => '+686',
    'iso_code' => 'KI',
  ),
  137 => 
  array (
    'id' => 160,
    'continent' => 7,
    'name' => 'Kuwait',
    'image' => 'kw.png',
    'trm' => 0.0,
    'code' => '+965',
    'iso_code' => 'KW',
  ),
  138 => 
  array (
    'id' => 161,
    'continent' => 7,
    'name' => 'Líbano',
    'image' => 'lb.png',
    'trm' => 0.0,
    'code' => '+961',
    'iso_code' => 'LB',
  ),
  139 => 
  array (
    'id' => 162,
    'continent' => 7,
    'name' => 'Laos',
    'image' => 'la.png',
    'trm' => 0.0,
    'code' => '+856',
    'iso_code' => 'LA',
  ),
  140 => 
  array (
    'id' => 163,
    'continent' => 3,
    'name' => 'Lesoto',
    'image' => 'ls.png',
    'trm' => 0.0,
    'code' => '+266',
    'iso_code' => 'LS',
  ),
  141 => 
  array (
    'id' => 164,
    'continent' => 2,
    'name' => 'Letonia',
    'image' => 'lv.png',
    'trm' => 0.0,
    'code' => '+371',
    'iso_code' => 'LV',
  ),
  142 => 
  array (
    'id' => 165,
    'continent' => 3,
    'name' => 'Liberia',
    'image' => 'lr.png',
    'trm' => 0.0,
    'code' => '+231',
    'iso_code' => 'LR',
  ),
  143 => 
  array (
    'id' => 166,
    'continent' => 3,
    'name' => 'Libia',
    'image' => 'ly.png',
    'trm' => 0.0,
    'code' => '+218',
    'iso_code' => 'LY',
  ),
  144 => 
  array (
    'id' => 167,
    'continent' => 2,
    'name' => 'Liechtenstein',
    'image' => 'li.png',
    'trm' => 0.0,
    'code' => '+423',
    'iso_code' => 'LI',
  ),
  145 => 
  array (
    'id' => 168,
    'continent' => 2,
    'name' => 'Lituania',
    'image' => 'lt.png',
    'trm' => 0.0,
    'code' => '+370',
    'iso_code' => 'LT',
  ),
  146 => 
  array (
    'id' => 169,
    'continent' => 2,
    'name' => 'Luxemburgo',
    'image' => 'lu.png',
    'trm' => 0.0,
    'code' => '+352',
    'iso_code' => 'LU',
  ),
  147 => 
  array (
    'id' => 170,
    'continent' => 2,
    'name' => 'Mónaco',
    'image' => 'mc.png',
    'trm' => 0.0,
    'code' => '+377',
    'iso_code' => 'MC',
  ),
  148 => 
  array (
    'id' => 171,
    'continent' => 7,
    'name' => 'Macao',
    'image' => 'mo.png',
    'trm' => 0.0,
    'code' => '+853',
    'iso_code' => 'MO',
  ),
  149 => 
  array (
    'id' => 172,
    'continent' => 1,
    'name' => 'Macedonia',
    'image' => 'mk.png',
    'trm' => 0.0,
    'code' => '+389',
    'iso_code' => 'MK',
  ),
  150 => 
  array (
    'id' => 173,
    'continent' => 3,
    'name' => 'Madagascar',
    'image' => 'mg.png',
    'trm' => 0.0,
    'code' => '+261',
    'iso_code' => 'MG',
  ),
  151 => 
  array (
    'id' => 174,
    'continent' => 3,
    'name' => 'Malawi',
    'image' => 'mw.png',
    'trm' => 0.0,
    'code' => '+265',
    'iso_code' => 'MW',
  ),
  152 => 
  array (
    'id' => 175,
    'continent' => 3,
    'name' => 'Mali',
    'image' => 'ml.png',
    'trm' => 0.0,
    'code' => '+223',
    'iso_code' => 'ML',
  ),
  153 => 
  array (
    'id' => 176,
    'continent' => 2,
    'name' => 'Malta',
    'image' => 'mt.png',
    'trm' => 0.0,
    'code' => '+356',
    'iso_code' => 'MT',
  ),
  154 => 
  array (
    'id' => 177,
    'continent' => 3,
    'name' => 'Marruecos',
    'image' => 'ma.png',
    'trm' => 0.0,
    'code' => '+212',
    'iso_code' => 'MA',
  ),
  155 => 
  array (
    'id' => 178,
    'continent' => 3,
    'name' => 'Mauricio',
    'image' => 'mu.png',
    'trm' => 0.0,
    'code' => '+230',
    'iso_code' => 'MU',
  ),
  156 => 
  array (
    'id' => 179,
    'continent' => 3,
    'name' => 'Mauritania',
    'image' => 'mr.png',
    'trm' => 0.0,
    'code' => '+222',
    'iso_code' => 'MR',
  ),
  157 => 
  array (
    'id' => 180,
    'continent' => 3,
    'name' => 'Mayotte',
    'image' => 'yt.png',
    'trm' => 0.0,
    'code' => '+262',
    'iso_code' => 'YT',
  ),
  158 => 
  array (
    'id' => 181,
    'continent' => 8,
    'name' => 'Micronesia',
    'image' => 'fm.png',
    'trm' => 0.0,
    'code' => '+691',
    'iso_code' => 'FM',
  ),
  159 => 
  array (
    'id' => 182,
    'continent' => 2,
    'name' => 'Moldavia',
    'image' => 'md.png',
    'trm' => 0.0,
    'code' => '+373',
    'iso_code' => 'MD',
  ),
  160 => 
  array (
    'id' => 183,
    'continent' => 7,
    'name' => 'Mongolia',
    'image' => 'mn.png',
    'trm' => 0.0,
    'code' => '+976',
    'iso_code' => 'MN',
  ),
  161 => 
  array (
    'id' => 184,
    'continent' => 2,
    'name' => 'Montenegro',
    'image' => 'me.png',
    'trm' => 0.0,
    'code' => '+382',
    'iso_code' => 'ME',
  ),
  162 => 
  array (
    'id' => 185,
    'continent' => 5,
    'name' => 'Montserrat',
    'image' => 'ms.png',
    'trm' => 0.0,
    'code' => '+1664',
    'iso_code' => 'MS',
  ),
  163 => 
  array (
    'id' => 186,
    'continent' => 3,
    'name' => 'Mozambique',
    'image' => 'mz.png',
    'trm' => 0.0,
    'code' => '+258',
    'iso_code' => 'MZ',
  ),
  164 => 
  array (
    'id' => 187,
    'continent' => 3,
    'name' => 'Namibia',
    'image' => 'na.png',
    'trm' => 0.0,
    'code' => '+264',
    'iso_code' => 'NA',
  ),
  165 => 
  array (
    'id' => 188,
    'continent' => 8,
    'name' => 'Nauru',
    'image' => 'nr.png',
    'trm' => 0.0,
    'code' => '+674',
    'iso_code' => 'NR',
  ),
  166 => 
  array (
    'id' => 189,
    'continent' => 7,
    'name' => 'Nepal',
    'image' => 'np.png',
    'trm' => 0.0,
    'code' => '+977',
    'iso_code' => 'NP',
  ),
  167 => 
  array (
    'id' => 190,
    'continent' => 5,
    'name' => 'Nicaragua',
    'image' => 'ni.png',
    'trm' => 0.0,
    'code' => '+505',
    'iso_code' => 'NI',
  ),
  168 => 
  array (
    'id' => 191,
    'continent' => 3,
    'name' => 'Niger',
    'image' => 'ne.png',
    'trm' => 0.0,
    'code' => '+227',
    'iso_code' => 'NE',
  ),
  169 => 
  array (
    'id' => 192,
    'continent' => 3,
    'name' => 'Nigeria',
    'image' => 'ng.png',
    'trm' => 0.0,
    'code' => '+234',
    'iso_code' => 'NG',
  ),
  170 => 
  array (
    'id' => 193,
    'continent' => 8,
    'name' => 'Niue',
    'image' => 'nu.png',
    'trm' => 0.0,
    'code' => '+683',
    'iso_code' => 'NU',
  ),
  171 => 
  array (
    'id' => 194,
    'continent' => 8,
    'name' => 'Nueva Caledonia',
    'image' => 'nc.png',
    'trm' => 0.0,
    'code' => '+687',
    'iso_code' => 'NC',
  ),
  172 => 
  array (
    'id' => 195,
    'continent' => 7,
    'name' => 'Omán',
    'image' => 'om.png',
    'trm' => 0.0,
    'code' => '+968',
    'iso_code' => 'OM',
  ),
  173 => 
  array (
    'id' => 196,
    'continent' => 8,
    'name' => 'Palau',
    'image' => 'pw.png',
    'trm' => 0.0,
    'code' => '+680',
    'iso_code' => 'PW',
  ),
  174 => 
  array (
    'id' => 197,
    'continent' => 5,
    'name' => 'Panamá',
    'image' => 'pa.png',
    'trm' => 0.0,
    'code' => '+507',
    'iso_code' => 'PA',
  ),
  175 => 
  array (
    'id' => 198,
    'continent' => 8,
    'name' => 'Papua Nueva Guinea',
    'image' => 'pg.png',
    'trm' => 0.0,
    'code' => '+675',
    'iso_code' => 'PG',
  ),
  176 => 
  array (
    'id' => 199,
    'continent' => 6,
    'name' => 'Paraguay',
    'image' => 'py.png',
    'trm' => 0.0,
    'code' => '+595',
    'iso_code' => 'PY',
  ),
  177 => 
  array (
    'id' => 200,
    'continent' => 8,
    'name' => 'Polinesia Francesa',
    'image' => 'pf.png',
    'trm' => 0.0,
    'code' => '+689',
    'iso_code' => 'PF',
  ),
  178 => 
  array (
    'id' => 201,
    'continent' => 2,
    'name' => 'Portugal',
    'image' => 'pt.png',
    'trm' => 0.0,
    'code' => '+351',
    'iso_code' => 'PT',
  ),
  179 => 
  array (
    'id' => 202,
    'continent' => 7,
    'name' => 'Qatar',
    'image' => 'qa.png',
    'trm' => 0.0,
    'code' => '+974',
    'iso_code' => 'QA',
  ),
  180 => 
  array (
    'id' => 203,
    'continent' => 3,
    'name' => 'República Centroafricana',
    'image' => 'cf.png',
    'trm' => 0.0,
    'code' => '+236',
    'iso_code' => 'CF',
  ),
  181 => 
  array (
    'id' => 204,
    'continent' => 2,
    'name' => 'República Checa',
    'image' => 'cz.png',
    'trm' => 0.0,
    'code' => '+420',
    'iso_code' => 'CZ',
  ),
  182 => 
  array (
    'id' => 205,
    'continent' => 5,
    'name' => 'República Dominicana',
    'image' => 'do.png',
    'trm' => 0.0,
    'code' => '+1809',
    'iso_code' => 'DO',
  ),
  183 => 
  array (
    'id' => 206,
    'continent' => 3,
    'name' => 'Ruanda',
    'image' => 'rw.png',
    'trm' => 0.0,
    'code' => '+250',
    'iso_code' => 'RW',
  ),
  184 => 
  array (
    'id' => 207,
    'continent' => 8,
    'name' => 'Samoa',
    'image' => 'ws.png',
    'trm' => 0.0,
    'code' => '+685',
    'iso_code' => 'WS',
  ),
  185 => 
  array (
    'id' => 208,
    'continent' => 8,
    'name' => 'Samoa Americana',
    'image' => 'as.png',
    'trm' => 0.0,
    'code' => '+1684',
    'iso_code' => 'AS',
  ),
  186 => 
  array (
    'id' => 209,
    'continent' => 5,
    'name' => 'San Bartolomé',
    'image' => 'bl.png',
    'trm' => 0.0,
    'code' => '+590',
    'iso_code' => 'BL',
  ),
  187 => 
  array (
    'id' => 210,
    'continent' => 5,
    'name' => 'San Cristóbal y Nieves',
    'image' => 'kn.png',
    'trm' => 0.0,
    'code' => '+1869',
    'iso_code' => 'KN',
  ),
  188 => 
  array (
    'id' => 211,
    'continent' => 2,
    'name' => 'San Marino',
    'image' => 'sm.png',
    'trm' => 0.0,
    'code' => '+378',
    'iso_code' => 'SM',
  ),
  189 => 
  array (
    'id' => 212,
    'continent' => 5,
    'name' => 'San Martín (Francia)',
    'image' => 'mf.png',
    'trm' => 0.0,
    'code' => '+1599',
    'iso_code' => 'MF',
  ),
  190 => 
  array (
    'id' => 213,
    'continent' => 4,
    'name' => 'San Pedro y Miquelón',
    'image' => 'pm.png',
    'trm' => 0.0,
    'code' => '+508',
    'iso_code' => 'PM',
  ),
  191 => 
  array (
    'id' => 214,
    'continent' => 5,
    'name' => 'San Vicente y las Granadinas',
    'image' => 'vc.png',
    'trm' => 0.0,
    'code' => '+1784',
    'iso_code' => 'VC',
  ),
  192 => 
  array (
    'id' => 215,
    'continent' => 3,
    'name' => 'Santa Elena',
    'image' => 'sh.png',
    'trm' => 0.0,
    'code' => '+290',
    'iso_code' => 'SH',
  ),
  193 => 
  array (
    'id' => 216,
    'continent' => 5,
    'name' => 'Santa Lucía',
    'image' => 'lc.png',
    'trm' => 0.0,
    'code' => '+1758',
    'iso_code' => 'LC',
  ),
  194 => 
  array (
    'id' => 217,
    'continent' => 3,
    'name' => 'Santo Tomé y Príncipe',
    'image' => 'st.png',
    'trm' => 0.0,
    'code' => '+239',
    'iso_code' => 'ST',
  ),
  195 => 
  array (
    'id' => 218,
    'continent' => 3,
    'name' => 'Senegal',
    'image' => 'sn.png',
    'trm' => 0.0,
    'code' => '+221',
    'iso_code' => 'SN',
  ),
  196 => 
  array (
    'id' => 219,
    'continent' => 2,
    'name' => 'Serbia',
    'image' => 'rs.png',
    'trm' => 0.0,
    'code' => '+381',
    'iso_code' => 'RS',
  ),
  197 => 
  array (
    'id' => 220,
    'continent' => 3,
    'name' => 'Seychelles',
    'image' => 'sc.png',
    'trm' => 0.0,
    'code' => '+248',
    'iso_code' => 'SC',
  ),
  198 => 
  array (
    'id' => 221,
    'continent' => 3,
    'name' => 'Sierra Leona',
    'image' => 'sl.png',
    'trm' => 0.0,
    'code' => '+232',
    'iso_code' => 'SL',
  ),
  199 => 
  array (
    'id' => 222,
    'continent' => 7,
    'name' => 'Siria',
    'image' => 'sy.png',
    'trm' => 0.0,
    'code' => '+963',
    'iso_code' => 'SY',
  ),
  200 => 
  array (
    'id' => 223,
    'continent' => 3,
    'name' => 'Somalia',
    'image' => 'so.png',
    'trm' => 0.0,
    'code' => '+252',
    'iso_code' => 'SO',
  ),
  201 => 
  array (
    'id' => 224,
    'continent' => 3,
    'name' => 'Sudán',
    'image' => 'sd.png',
    'trm' => 0.0,
    'code' => '+249',
    'iso_code' => 'SD',
  ),
  202 => 
  array (
    'id' => 225,
    'continent' => 6,
    'name' => 'Surinám',
    'image' => 'sr.png',
    'trm' => 0.0,
    'code' => '+597',
    'iso_code' => 'SR',
  ),
  203 => 
  array (
    'id' => 226,
    'continent' => 3,
    'name' => 'Swazilandia',
    'image' => 'sz.png',
    'trm' => 0.0,
    'code' => '+268',
    'iso_code' => 'SZ',
  ),
  204 => 
  array (
    'id' => 227,
    'continent' => 7,
    'name' => 'Tadjikistán',
    'image' => 'tj.png',
    'trm' => 0.0,
    'code' => '+992',
    'iso_code' => 'TJ',
  ),
  205 => 
  array (
    'id' => 228,
    'continent' => 7,
    'name' => 'Taiwán',
    'image' => 'tw.png',
    'trm' => 0.0,
    'code' => '+886',
    'iso_code' => 'TW',
  ),
  206 => 
  array (
    'id' => 229,
    'continent' => 3,
    'name' => 'Tanzania',
    'image' => 'tz.png',
    'trm' => 0.0,
    'code' => '+255',
    'iso_code' => 'TZ',
  ),
  207 => 
  array (
    'id' => 230,
    'continent' => 7,
    'name' => 'Timor Oriental',
    'image' => 'tl.png',
    'trm' => 0.0,
    'code' => '+670',
    'iso_code' => 'TL',
  ),
  208 => 
  array (
    'id' => 231,
    'continent' => 3,
    'name' => 'Togo',
    'image' => 'tg.png',
    'trm' => 0.0,
    'code' => '+228',
    'iso_code' => 'TG',
  ),
  209 => 
  array (
    'id' => 232,
    'continent' => 8,
    'name' => 'Tokelau',
    'image' => 'tk.png',
    'trm' => 0.0,
    'code' => '+690',
    'iso_code' => 'TK',
  ),
  210 => 
  array (
    'id' => 233,
    'continent' => 8,
    'name' => 'Tonga',
    'image' => 'to.png',
    'trm' => 0.0,
    'code' => '+676',
    'iso_code' => 'TO',
  ),
  211 => 
  array (
    'id' => 234,
    'continent' => 5,
    'name' => 'Trinidad y Tobago',
    'image' => 'tt.png',
    'trm' => 0.0,
    'code' => '+1868',
    'iso_code' => 'TT',
  ),
  212 => 
  array (
    'id' => 235,
    'continent' => 3,
    'name' => 'Tunez',
    'image' => 'tn.png',
    'trm' => 0.0,
    'code' => '+216',
    'iso_code' => 'TN',
  ),
  213 => 
  array (
    'id' => 236,
    'continent' => 7,
    'name' => 'Turkmenistán',
    'image' => 'tm.png',
    'trm' => 0.0,
    'code' => '+993',
    'iso_code' => 'TM',
  ),
  214 => 
  array (
    'id' => 237,
    'continent' => 8,
    'name' => 'Tuvalu',
    'image' => 'tv.png',
    'trm' => 0.0,
    'code' => '+688',
    'iso_code' => 'TV',
  ),
  215 => 
  array (
    'id' => 238,
    'continent' => 2,
    'name' => 'Ucrania',
    'image' => 'ua.png',
    'trm' => 0.0,
    'code' => '+380',
    'iso_code' => 'UA',
  ),
  216 => 
  array (
    'id' => 239,
    'continent' => 3,
    'name' => 'Uganda',
    'image' => 'ug.png',
    'trm' => 0.0,
    'code' => '+256',
    'iso_code' => 'UG',
  ),
  217 => 
  array (
    'id' => 240,
    'continent' => 6,
    'name' => 'Uruguay',
    'image' => 'uy.png',
    'trm' => 0.0,
    'code' => '+598',
    'iso_code' => 'UY',
  ),
  218 => 
  array (
    'id' => 241,
    'continent' => 7,
    'name' => 'Uzbekistán',
    'image' => 'uz.png',
    'trm' => 0.0,
    'code' => '+998',
    'iso_code' => 'UZ',
  ),
  219 => 
  array (
    'id' => 242,
    'continent' => 8,
    'name' => 'Vanuatu',
    'image' => 'vu.png',
    'trm' => 0.0,
    'code' => '+678',
    'iso_code' => 'VU',
  ),
  220 => 
  array (
    'id' => 243,
    'continent' => 8,
    'name' => 'Wallis y Futuna',
    'image' => 'wf.png',
    'trm' => 0.0,
    'code' => '+681',
    'iso_code' => 'WF',
  ),
  221 => 
  array (
    'id' => 244,
    'continent' => 7,
    'name' => 'Yemen',
    'image' => 'ye.png',
    'trm' => 0.0,
    'code' => '+967',
    'iso_code' => 'YE',
  ),
  222 => 
  array (
    'id' => 245,
    'continent' => 3,
    'name' => 'Yibuti',
    'image' => 'dj.png',
    'trm' => 0.0,
    'code' => '+253',
    'iso_code' => 'DJ',
  ),
  223 => 
  array (
    'id' => 246,
    'continent' => 3,
    'name' => 'Zambia',
    'image' => 'zm.png',
    'trm' => 0.0,
    'code' => '+260',
    'iso_code' => 'ZM',
  ),
  224 => 
  array (
    'id' => 247,
    'continent' => 3,
    'name' => 'Zimbabue',
    'image' => 'zw.png',
    'trm' => 0.0,
    'code' => '+263',
    'iso_code' => 'ZW',
  ),
  225 => 
  array (
    'id' => 248,
    'continent' => 5,
    'name' => 'Anguila',
    'image' => 'ai.png',
    'trm' => 0.0,
    'code' => '+1264',
    'iso_code' => 'AI',
  ),
  226 => 
  array (
    'id' => 249,
    'continent' => 1,
    'name' => 'Antártida',
    'image' => 'aq.png',
    'trm' => 0.0,
    'code' => '+672',
    'iso_code' => 'AQ',
  ),
  227 => 
  array (
    'id' => 250,
    'continent' => 5,
    'name' => 'Antillas Neerlandesas',
    'image' => 'an.png',
    'trm' => 0.0,
    'code' => '+599',
    'iso_code' => 'AN',
  ),
  228 => 
  array (
    'id' => 252,
    'continent' => 2,
    'name' => 'Isla de Man',
    'image' => 'im.png',
    'trm' => 0.0,
    'code' => '+44',
    'iso_code' => 'IM',
  ),
  229 => 
  array (
    'id' => 253,
    'continent' => 8,
    'name' => 'Isla de Navidad',
    'image' => 'cx.png',
    'trm' => 0.0,
    'code' => '+61',
    'iso_code' => 'CX',
  ),
  230 => 
  array (
    'id' => 254,
    'continent' => 6,
    'name' => 'Curazao',
    'image' => '',
    'trm' => 0.0,
    'code' => '+599',
    'iso_code' => 'CW',
  ),
));
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}
