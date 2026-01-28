<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Currency;
use Illuminate\Support\Str;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // source: https://www.nationsonline.org/oneworld/currencies.htm

        Currency::Create([ // 1
            'name' => 'Zambian Kwacha',
            'slug' => Str::slug('Zambian Kwacha'),
            'code' => 'ZMW',
        ]);

        Currency::Create([ // 2
            'name' => 'Bristish Pound Sterling',
            'slug' => Str::slug('Bristish Pound Sterling'),
            'code' => 'GBP',
        ]);

        Currency::Create([ // 3
            'name' => 'Euro',
            'slug' => Str::slug('Euro'),
            'code' => 'Euro',
        ]);

        /**
         * In 19 countries of the European Union, the Euro is the sole legal tender. 
         * Additionally, Andorra, Monaco, San Marino, and the Vatican City 
         * use the Euro as their official currency and issue their own coins.
         */

        Currency::Create([ // 4
            'name' => 'United States Dollar',
            'slug' => Str::slug('United States Dollar'),
            'code' => 'USD',
        ]);

        /**
         * The U.S. Dollar and the Euro are important international reserve currencies. 
         * The US Dollar is the official currency in the US and its territories; 
         * it is also used in several countries outside the USA as the legal tender. 
         * Countries in which the US Dollar is the official currency: East Timor, Ecuador, 
         * El Salvador, Federated States of Micronesia, Marshall Islands, 
         * Palau, Panama, and Zimbabwe.
         */

        Currency::Create([ // 5
            'name' => 'Canadian Dollar',
            'slug' => Str::slug('Canadian Dollar'),
            'code' => 'CAD',
        ]);

        Currency::Create([ // 6
            'name' => 'Australian Dollar',
            'slug' => Str::slug('Australian Dollar'),
            'code' => 'AUD',
        ]);

        Currency::Create([ // 7
            'name' => 'New Zealand Dollar',
            'slug' => Str::slug('New Zealand Dollar'),
            'code' => 'NZD',
        ]);

        Currency::Create([ // 8
            'name' => 'Japanese Yen',
            'slug' => Str::slug('Japanese Yen'),
            'code' => 'JPY',
        ]);

        Currency::Create([ // 9
            'name' => 'Swiss Franc', // Switzerland
            'slug' => Str::slug('Swiss Franc'),
            'code' => 'CHF',
        ]);

        Currency::Create([ // 10
            'name' => 'Chinese Yuan',
            'slug' => Str::slug('Chinese Yuan'),
            'code' => 'Yen',
        ]);

        Currency::Create([ // 11
            'name' => 'Swedish Krona',
            'slug' => Str::slug('Swedish Krona'),
            'code' => 'SEK',
        ]);

        Currency::Create([ // 12
            'name' => 'Mexican Peso',
            'slug' => Str::slug('Mexican Peso'),
            'code' => 'MXN',
        ]);

        Currency::Create([ // 13
            'name' => 'Argentine Peso',
            'slug' => Str::slug('Argentine Peso'),
            'code' => 'ARS',
        ]);

        Currency::Create([ // 14
            'name' => 'Chilean Peso',
            'slug' => Str::slug('Chilean Peso'),
            'code' => 'CLP',
        ]);

        Currency::Create([ // 15
            'name' => 'Colombia Peso',
            'slug' => Str::slug('Colombia Peso'),
            'code' => 'COP',
        ]);

        Currency::Create([ // 16
            'name' => 'Cuba Peso',
            'slug' => Str::slug('Cuba Peso'),
            'code' => 'CUP',
        ]);

        Currency::Create([ // 17
            'name' => 'Philippine Peso',
            'slug' => Str::slug('Philippine Peso'),
            'code' => 'PHP',
        ]);

        Currency::Create([ // 18
            'name' => 'Brazilian Real',
            'slug' => Str::slug('Brazilian Real'),
            'code' => 'BRL',
        ]);

        Currency::Create([ // 19
            'name' => 'Kenyan Shilling',
            'slug' => Str::slug('Kenyan Shilling'),
            'code' => 'KES',
        ]);

        Currency::Create([ // 20
            'name' => 'Tanzanian Shilling',
            'slug' => Str::slug('Tanzanian Shilling'),
            'code' => 'TZS',
        ]);

        Currency::Create([ // 21
            'name' => 'Uganda Shilling',
            'slug' => Str::slug('Uganda Shilling'),
            'code' => 'UGX',
        ]);

        Currency::Create([ // 22
            'name' => 'Angolan Kwanza',
            'slug' => Str::slug('Angolan Kwanza'),
            'code' => 'AOA',
        ]);

        Currency::Create([ // 23
            'name' => 'Botswanan Pula',
            'slug' => Str::slug('Botswanan Pula'),
            'code' => 'BWP',
        ]);

        Currency::Create([ // 24
            'name' => 'Kwacha', // Malawi
            'slug' => Str::slug('Kwacha'),
            'code' => 'MWK',
        ]);

        Currency::Create([ // 25
            'name' => 'Zimbabwe Dollar',
            'slug' => Str::slug('Zimbabwe Dollar'),
            'code' => 'ZWD',
        ]);

        Currency::Create([ // 26
            'name' => 'Namibia Dollar',
            'slug' => Str::slug('Namibia Dollar'),
            'code' => 'NAD',
        ]);

        Currency::Create([ // 27
            'name' => 'South African Rand',
            'slug' => Str::slug('South African Rand'),
            'code' => 'ZAR',
        ]);

        Currency::Create([ // 28
            'name' => 'Nigerian Naira',
            'slug' => Str::slug('Nigerian Naira'),
            'code' => 'NGN',
        ]);

        Currency::Create([ // 29
            'name' => 'Rwanda Franc',
            'slug' => Str::slug('Rwanda Franc'),
            'code' => 'RWD',
        ]);

        Currency::Create([ // 30
            'name' => 'Egyptian Pound',
            'slug' => Str::slug('Egyptian Pound'),
            'code' => 'EGP',
        ]);

        Currency::Create([ // 31
            'name' => 'Ethiopian Birr',
            'slug' => Str::slug('Ethiopian Birr'),
            'code' => 'ETB',
        ]);

        Currency::Create([ // 32
            'name' => 'Burundi Franc',
            'slug' => Str::slug('Burundi Franc'),
            'code' => 'BIF',
        ]);

        Currency::Create([ // 33
            'name' => 'South Sudanese pound',
            'slug' => Str::slug('South Sudanese pound'),
            'code' => 'SSP',
        ]);

        Currency::Create([ // 34
            'name' => 'Mozambican Metical',
            'slug' => Str::slug('Mozambican Metical'),
            'code' => 'MZM',
        ]);

        Currency::Create([ // 35
            'name' => 'CFA Franc BEAC', // Countries: Cameroon, Chad & Central African Republic
            'slug' => Str::slug('CFA Franc BEAC'),
            'code' => 'XAF',
        ]);

        Currency::Create([ // 36
            'name' => 'Franc Congolais', // Congo DR
            'slug' => Str::slug('Franc Congolais'),
            'code' => 'CDF',
        ]);

        Currency::Create([ // 37
            'name' => 'Malagasy Franc', // Madagascar
            'slug' => Str::slug('Malagasy Franc'),
            'code' => 'MDF',
        ]);

        Currency::Create([ // 38
            'name' => 'Norwegian Krone', // Norway
            'slug' => Str::slug('Norwegian Krone'),
            'code' => 'NOK',
        ]);

        Currency::Create([ // 39
            'name' => 'Danish Kroner', // Denmark
            'slug' => Str::slug('Danish Kroner'),
            'code' => 'DKK',
        ]);

        Currency::Create([ // 40
            'name' => 'Hong Kong Dollar',
            'slug' => Str::slug('Hong Kong Dollar'),
            'code' => 'HKD',
        ]);

        Currency::Create([ // 41
            'name' => 'Singapore Dolla',
            'slug' => Str::slug('Singapore Dolla'),
            'code' => 'SGD',
        ]);

        Currency::Create([ // 42
            'name' => 'Jamaican Dollar',
            'slug' => Str::slug('Jamaican Dollar'),
            'code' => 'JMD',
        ]);

        Currency::Create([ // 43
            'name' => 'Malaysian Ringgit', // Malaysia
            'slug' => Str::slug('Malaysian Ringgit'),
            'code' => 'MYR',
        ]);

        Currency::Create([ // 44
            'name' => 'Russian Ruble',
            'slug' => Str::slug('Russian Ruble'),
            'code' => 'RUR',
        ]);

        Currency::Create([ // 45
            'name' => 'Indian Rupee',
            'slug' => Str::slug('Indian Rupee'),
            'code' => 'INR',
        ]);

        Currency::Create([ // 46
            'name' => 'Pakistan Rupee',
            'slug' => Str::slug('Pakistan Rupee'),
            'code' => 'PKR',
        ]);

        Currency::Create([ // 47
            'name' => 'Polish Zloty',
            'slug' => Str::slug('Polish Zloty'),
            'code' => 'PLN',
        ]);

        Currency::Create([ // 50
            'name' => 'Saudi Riyal', // Saudi Arabia
            'slug' => Str::slug('Saudi Riyal'),
            'code' => 'SAR',
        ]);

        Currency::Create([ // 51
            'name' => 'Qatari Rial', // Qatar
            'slug' => Str::slug('Qatari Rial'),
            'code' => 'QAR',
        ]);

        Currency::Create([ // 52
            'name' => 'UAE Dirham', // United Arab Emirates
            'slug' => Str::slug('UAE Dirham'),
            'code' => 'AED',
        ]);

        Currency::Create([ // 53
            'name' => '	Iranian Rial', // Iran
            'slug' => Str::slug('	Iranian Rial'),
            'code' => 'IDR',
        ]);

        Currency::Create([ // 54
            'name' => 'Iraqi Dinar', // Iraq
            'slug' => Str::slug('Iraqi Dinar'),
            'code' => 'IQD',
        ]);

        Currency::Create([ // 55
            'name' => 'Israel', // Israel
            'slug' => Str::slug('New Israeli Sheqel'),
            'code' => 'ILS',
        ]);

        Currency::Create([ // 56
            'name' => 'North Korean Won',
            'slug' => Str::slug('North Korean Won'),
            'code' => 'NPW',
        ]);

        Currency::Create([ // 57
            'name' => 'Won', // South Korean Won
            'slug' => Str::slug('Won'),
            'code' => 'Won',
        ]);

        Currency::Create([ // 58
            'name' => 'Thai Baht', // Thailand
            'slug' => Str::slug('Thai Baht'),
            'code' => 'THB',
        ]);

        Currency::Create([ // 59
            'name' => 'Tunisian Dinar', // Tunisia
            'slug' => Str::slug('Tunisian Dinar'),
            'code' => 'TND',
        ]);

        Currency::Create([ // 60
            'name' => 'Yeni Türk Liras', // Turkey
            'slug' => Str::slug('Yeni Türk Liras'),
            'code' => 'TRY',
        ]);

        Currency::Create([ // 61
            'name' => 'Ukrainian Hryvnia', // 	Ukraine
            'slug' => Str::slug('Ukrainian Hryvnia'),
            'code' => 'UAH',
        ]);

        Currency::Create([ // 62
            'name' => 'Cedi', // Ghana
            'slug' => Str::slug('Cedi'),
            'code' => 'GHC',
        ]);

        Currency::Create([ // 63
            'name' => 'Algerian Dinar',
            'slug' => Str::slug('Algerian Dinar'),
            'code' => 'AGD',
        ]);

        Currency::Create([ // 64
            'name' => 'Peruvian',
            'slug' => Str::slug('Peruvian'),
            'code' => 'PEN',
        ]);

        Currency::Create([ // 65
            'name' => 'Kuwaiti Dinar',
            'slug' => Str::slug('Kuwaiti Dinar'),
            'code' => 'KWD',
        ]);

        Currency::Create([ // 66
            'name' => 'Afghan Afghani',
            'slug' => Str::slug('Afghan Afghani'),
            'code' => 'AFN',
        ]);

        Currency::Create([ // 67
            'name' => 'Forint',
            'slug' => Str::slug('Forint'),
            'code' => 'HUF',
        ]);

        Currency::Create([ // 68
            'name' => 'Leu', // Romania
            'slug' => Str::slug('Leu'),
            'code' => 'ROL',
        ]);

        Currency::Create([ // 69
            'name' => 'Yameni Rial', // Yamen
            'slug' => Str::slug('Yameni Rial'),
            'code' => 'YML', // counter check
        ]);

        Currency::Create([ // 70
            'name' => 'Croatian Kuna', // Croatia
            'slug' => Str::slug('Croatian Kuna'),
            'code' => 'CRC',
        ]);

        Currency::Create([ // 71
            'name' => 'Iceland Krona',
            'slug' => Str::slug('Iceland Krona'),
            'code' => 'ISK',
        ]);
    }
}
