<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Individual 1.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Kelvin Chitumbo',
            'position' => 'Director',
            'mobile_number' => '0977 766647/0967 766647',
            'next_of_kin' => 'Mrs. Chitumbo',
            'next_of_kin_number' => '0977 610399/840786',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 2.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Andrew Mwansa',
            'position' => 'SC',
            'mobile_number' => '0962 219859/0953 823777',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 3.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Peter Mutale',
            'position' => 'CI',
            'mobile_number' => '0977 702013',
            'next_of_kin' => 'Mrs. Mutale',
            'next_of_kin_number' => '0977 633186',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 4.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mrs. Chola Mbilima',
            'position' => 'SIFCM',
            'mobile_number' => '0977 723853/0954 171094',
            'next_of_kin' => 'Mr. Mbilima',
            'next_of_kin_number' => '0977 826856',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
        ]);

        // Individual 5.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Kasenga Hara',
            'position' => 'SIT',
            'mobile_number' => '0955 751982/0967 108246',
            'next_of_kin' => 'Mrs. Hara',
            'next_of_kin_number' => '0976 108246',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 6.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. James Kasongo',
            'position' => 'FCMI',
            'mobile_number' => '0978 280463',
            'next_of_kin' => 'Mr. Kasongo',
            'next_of_kin_number' => '0977 245797',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 7.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mrs. Mpunga Simukwai',
            'position' => 'PRCM',
            'mobile_number' => '0979 849713',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 8.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Chongo Chileshe',
            'position' => 'FAM',
            'mobile_number' => '0968 076912',
            'next_of_kin' => 'Mrs. Chileshe',
            'next_of_kin_number' => '0966 192711',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 9.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Cosam Siwale',
            'position' => 'ACC',
            'mobile_number' => '0977/0966 621800/0955 721800',
            'next_of_kin' => 'Mrs. Siwale',
            'next_of_kin_number' => '0977590081',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 10.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Lloyd Beensi',
            'position' => 'TISA',
            'mobile_number' => '0977 418489',
            'next_of_kin' => 'Mrs. Beensi',
            'next_of_kin_number' => '0975 264776',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 11.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Curtis Muleya',
            'position' => 'TISA',
            'mobile_number' => '0969 560859/0977 685997',
            'next_of_kin' => 'Mrs. Muleya',
            'next_of_kin_number' => '0965 004200/0977 476867',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 12.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mrs. Mwila Kaseba',
            'position' => 'EA',
            'mobile_number' => '0977 872358/0955 872358/0962 822358',
            'next_of_kin' => '',
            'next_of_kin_number' => '0972 423367',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 13.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Nchimunya Mazila',
            'position' => 'PO',
            'mobile_number' => '0977 403185/0955 403185/0965 403185 ',
            'next_of_kin' => '',
            'next_of_kin_number' => '0972 423367',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 14.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Chrispin Lukwanda',
            'position' => 'RCIO',
            'mobile_number' => '0971 591498/0955465579/0969 191371',
            'next_of_kin' => 'Mrs.  Lukwanda',
            'next_of_kin_number' => '0979 279733',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 15.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Pamela Nkhowani',
            'position' => 'Rec',
            'mobile_number' => '0977 521395/0955 446032',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 16.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mrs. Ruth Mwiinga',
            'position' => 'CAO',
            'mobile_number' => '0979 799583/0967 318192/0954 087176',
            'next_of_kin' => 'Ms. Mwenya Sichula',
            'next_of_kin_number' => '0979 513013',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 17.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mrs. Annie Chileshe',
            'position' => 'OA',
            'mobile_number' => '0966 744368/0974 343719',
            'next_of_kin' => 'Ms. Chanda Chileshe',
            'next_of_kin_number' => '0969 173320/0976329570',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 18.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Katumbi Nyundu',
            'position' => 'SO',
            'mobile_number' => '0975 283003',
            'next_of_kin' => 'Home',
            'next_of_kin_number' => '0966 780120',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 19.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Mandamu Mayowe',
            'position' => 'PRO',
            'mobile_number' => '0977 484906',
            'next_of_kin' => 'Mother - Ms. Rhoda Banda/Ruth Manda',
            'next_of_kin_number' => '0977 623584/0976252814',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 20.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Kalusha Sakala',
            'position' => 'OSSI',
            'mobile_number' => '0975 858920',
            'next_of_kin' => 'Mother - Mrs. Sakala',
            'next_of_kin_number' => '0977 802156',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 21.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mrs. Clara Zulu',
            'position' => 'RWSSI',
            'mobile_number' => '0977 110556',
            'next_of_kin' => 'Home',
            'next_of_kin_number' => '0962 225607',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 22.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Emmanuel Nshinga',
            'position' => 'Driver',
            'mobile_number' => '0977 677841/0973 313623/0963 518813',
            'next_of_kin' => 'Mrs. Nshinga',
            'next_of_kin_number' => '0975 600635',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 23.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Thomas Phiri',
            'position' => 'Driver',
            'mobile_number' => '0977 419276/0969 216449',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'permanent',
            'created_at' => Carbon::now(),
        ]);

        // Individual 24.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Julio Tembo',
            'position' => 'Relief Accounts Assistant',
            'mobile_number' => '0971 742739',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'relief',
            'created_at' => Carbon::now(),
        ]);

        // Individual 25.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Jackson Samba',
            'position' => 'Relief Driver',
            'mobile_number' => '0977 589693',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'relief',
            'created_at' => Carbon::now(),
        ]);

        // Individual 26.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Cynthia Kapasa',
            'position' => 'Relief OA',
            'mobile_number' => '0974 296642/0968 959541',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => 'relief',
            'created_at' => Carbon::now(),
        ]);

        // Individual 27.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Violet Tembo',
            'position' => 'Relief OA',
            'mobile_number' => '0977 622970',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'NWASCO',
            'contract' => 'relief',
            'created_at' => Carbon::now(),
        ]);

        // Individual 28.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Mavis Yamfwa',
            'position' => 'Cleaner',
            'mobile_number' => '0978 575835/0965 442440',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'Twatasha Cleaners',
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 29.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Fostina',
            'position' => 'Cleaner',
            'mobile_number' => '',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'Twatasha Cleaners',
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 30.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Ruth Mpombanya',
            'position' => 'Cleaner',
            'mobile_number' => '0770 280 111',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'Twatasha Cleaners',
            'organization_id' => 1,
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 31.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Richard Mwanza',
            'position' => 'Gardener',
            'mobile_number' => '0979 794688/0964 336260',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 32.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Mr. Angelo Mukupo',
            'position' => 'Gardener',
            'mobile_number' => '0979 794688',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'NWASCO',
            'organization_id' => 1,
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 33.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Yvonne Magawa',
            'position' => '',
            'mobile_number' => '0977 481277/0955 032821',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'ESAWAS',
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 34.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Mwanika Banda',
            'position' => '',
            'mobile_number' => '0977 392731',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'ESAWAS',
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 35.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Dr. Chongo Mukuzo',
            'position' => '',
            'mobile_number' => '0977 495560',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'Zambia Water Partnership',
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 36.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Ms. Pherile Phiri',
            'position' => '',
            'mobile_number' => '0971 172151',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'Zambia Water Partnership',
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 37.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Memory Phiri',
            'position' => '',
            'mobile_number' => '0974 268356',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'LuWSI Secretariat',
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 38.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Sandra Ngozo',
            'position' => '',
            'mobile_number' => '0975 007122',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'LuWSI Secretariat',
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 39.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Rosemary N\'cube',
            'position' => '',
            'mobile_number' => '0978 476685',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'SAG Secretariat',
            'contract' => '',
            'created_at' => Carbon::now(),
        ]);

        // Individual 40.
        Contact::Create([
            'user_id' => 1,
            'name' => 'Kanai Steve W.',
            'position' => 'Assistant Systems Officer',
            'mobile_number' => '0975 651046',
            'next_of_kin' => '',
            'next_of_kin_number' => '',
            'organization' => 'NWASCO',
            'contract' => 'consultant',
            'created_at' => Carbon::now(),
        ]);

        // CU 1.
        // Contact::Create([
        //     'name' => '',
        //     'position' => 'Managing Director',
        //     'organization' => '',
        //     'box_number' => '',
        //     'address' => '',
        //     'town' => '',
        //     'organization_id' => 1,
        // ]);

        // Secretary 1.
        // Contact::Create([
        //     'name' => '',
        //     'position' => 'Managing Director',
        //     'organization' => '',
        //     'box_number' => '',
        //     'address' => '',
        //     'town' => '',
        //     'organization_id' => 1,
        // ]);
    }
}
