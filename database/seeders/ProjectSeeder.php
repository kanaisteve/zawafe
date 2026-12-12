<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // =============================== Strategic Objective: Information Systems

        // 1. MyWatSan Quick Fix
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'MyWatSan Quick Fix',
            'slug' => Str::slug('MyWatSan Quick Fix'),
            'url' => 'https://mywatsan.com',
            'department_id' => 7,
            'category_id' => 2,
            'description' => 'MyWatSan Quick Fix is designed to help organiztions effectively manage and resolve customer compliants.  The application allows customers to lodge in compliants and check the status of the compliants. The compliants once lodged in are escalated automatically within the CU\'s resolution workflow to NWASCO. For CUs whose billing systems have been integrated with MyWatSan, customers are able to check their bills and payment status. Features include: Compliants lodging; Tracking and monitoring; Notifications and alert; Resolution workflow; Reporting and analytics; Integration with other systems; and Feedback collection. NWASCO has ensured that all CUs without a compliants platform, as well as those opting to use the platform independently, have successfully integrated it into their operations.',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'HTML, CSS, JavaScript, jQuery, PHP, MySQL, Dart, Flutter',
            'budget' => 1000000,
            'priority' => 'high',
            'status' => 'work-in-progress',
            'user_id' => 2,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 2. GIS
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'Geographic Information System',
            'slug' => Str::slug('Geographic Information System'),
            'url' => 'https://nwasco.org.zm/gis',
            'department_id' => 7,
            'category_id' => 2,
            'description' => '',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'mWater, Kobot',
            'budget' => 2000000,
            'priority' => 'high',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 3. Resource Centre Application
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'Resource Centre Application',
            'slug' => Str::slug('Resource Centre Application'),
            'url' => 'https://resource.nwasco.net',
            'department_id' => 7,
            'category_id' => 2,
            'description' => 'This is a one stop online document management hub that hosts WSS sector information. It is intended for the generatl public to view and download WSS sector and related documents. NWASCO established the resource centre in 2011 which is a library for WSS and other related sector information. The centre is stocked with hard copy documents. Recognising that paper storage requires significant physical space and has limitations in access, the application was developed in 2023 to provide greater control, enhance access and process efficiency for sharing of infromation. Links to other information sources within the institution have ben embedded in the resource centre application for ease of access.',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'HTML, CSS, JavaScript, jQuery, PHP, MySQL',
            'budget' => 1000000,
            'priority' => 'medium',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 4. Peer to Peer
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'Peer to Peer Application',
            'slug' => Str::slug('Peer to Peer Application'),
            'url' => 'https://resource.nwasco.net/peer-to-peer',
            'department_id' => 7,
            'category_id' => 2,
            'description' => 'NWASCO\' Peer-to-Peer Online application is a strategic initiative aimed at enhancing the performance of water utilities through knowledge exchange. This online platform faciliates staff members from various CUs to apply for exchange learning visits, fostering collaborative knowledge-sharing. The platform is open to all staff members employed by the 11 CUs and particularly operatives. The objective is to provide them with an opportunity to learn fro their counterparts in other water utilities, promoting a dynamic and cooperative approach to advancing skills and knowledge within the sector. So, far about 43 staff have participated in peer to peer learning visits.',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'HTML, CSS, JavaScript, jQuery, PHP, MySQL',
            'budget' => 1000000,
            'priority' => 'medium',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 5. ZAWAFE
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'ZAWAFE App',
            'slug' => Str::slug('ZAWAFE App'),
            'url' => 'https://resource.nwasco.net/zawafe',
            'department_id' => 7,
            'category_id' => 2,
            'description' => 'The Zambia Water Forum and Exhibition (ZAWAFE) is the largest water Forum in the country. Since 2011, ZAWAFE has hosted eleven (11) successful fora in a quest to raise awareness on the importance of water, sanitation and good hygiene practices. As known, water is critical for achieving Vision 2030 and plays an important role in all sectors of the economy. Its criticality is acknowledged in different sectors and as such, it should be well managed. To achieve this, the forum brings together various national and international stakeholders to share best practices on water management and mainstreaming water as a core component of social and economic development.',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'HTML, CSS, JavaScript, jQuery, PHP, MySQL',
            'budget' => 1000000,
            'priority' => 'high',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 6. RWSS App
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'RWSS App',
            'slug' => Str::slug('RWSS App'),
            'url' => 'https://resource.nwasco.net/rwss',
            'department_id' => 7,
            'category_id' => 2,
            'description' => '',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'Dart, Flutter, PHP, MySQL',
            'budget' => 1000000,
            'priority' => 'high',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 7. NWASCO Information System
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'NWASCO Information System',
            'slug' => Str::slug('NWASCO Information System'),
            'url' => 'https://resource.nwasco.net/nis',
            'department_id' => 7,
            'category_id' => 2,
            'description' => '',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'HTML, CSS, JavaScript, jQuery, PHP, CodeIgnitor, MySQL',
            'budget' => 1000000,
            'priority' => 'high',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 8. IMIS App
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'IMIS App',
            'slug' => Str::slug('IMIS App'),
            'url' => 'https://resource.nwasco.net/imis',
            'department_id' => 7,
            'category_id' => 2,
            'description' => '',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'HTML, CSS, JavaScript, jQuery, PHP, CodeIgnitor, MySQL',
            'budget' => 1000000,
            'priority' => 'medium',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 9. Water Meter Reading
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'Water Meter Reading App',
            'slug' => Str::slug('Water Meter Reading App'),
            'url' => 'https://watermeter.com',
            'department_id' => 7,
            'category_id' => 2,
            'description' => 'A water meter reading application is a technology that can be used by meter readers to record water usage and transit the data to a central server for analysis and billing in real time. This technology is designed to address and overcome billing challenges linked to precise meter reading. The development and deployment of a meter reading application has revolusionalized the billing process by providing real-time data on water consumption patterns. With support from Cooperating Partners such as VEI and AfDB and through internatlly generated resouces, a number of CUs namely NWSC SWSC, MWSC, CHWSC, EWSC and LPWSC, have embraced the technology and have since began to implement it.',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'Java, Dart, Android',
            'budget' => 100000,
            'priority' => 'low',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 10. Electronic Billing System
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'Electronic Billing System',
            'slug' => Str::slug('Electronic Billing System'),
            'url' => 'https://resource.nwasco.net/electronic-billing',
            'department_id' => 7,
            'category_id' => 2,
            'description' => 'Electronic Billing System is a digital solution that facilitates the electronic generation, dispatch and tracking of invoices. It eliminates the need for tradiitonal paper based billing methods and enables electronic billing (e-billing), which not only contributes to substantial cost savings and promotes environmental sustainability. Electronic billing provides multiple modes of sending bills such as emails, SMS WhatsApp and online through web browser. Almost all the CUs in Zambia utilise e-billing and transmit monthly water and sanitation bill via emails, text messages, mobile applications and through web based platforms such as MyWatSan Quick Fix. This reduces the time taken to deliver bills, thus allowing customers to make payments in good time.',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'HTML, CSS, JavaScript, jQuery, PHP, MySQL',
            'budget' => 1000000,
            'priority' => 'medium',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 10. Electronic Payment System
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'Electronic Payment System',
            'slug' => Str::slug('Electronic Payment System'),
            'url' => 'https://resource.nwasco.net/electronic-payment',
            'department_id' => 7,
            'category_id' => 2,
            'description' => 'Electronic payment systems (e-payment) allow customers to pay for goods and services without using cash or cheques. With accelerated digitisation brought about by the aftermath of the COVID-19 pandemic, water and sanitation service providers are increasingly adopting cashless payment methods which have been embraced by consumers. The introduction of mobile payment options, digital wallets and online platform have notably enhanced the efficiency and transparency of financial transactions in the sector. For the customer it is more convenient as it reduces waiting time and makes it easy for payments to be made. For the CU, it reduces costs associated with to human resources, mitigates the risk of errors and theft during cash handling and receipting and reduces paperwork. ',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'HTML, CSS, JavaScript, jQuery, PHP, MySQL',
            'budget' => 1000000,
            'priority' => 'medium',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 12. ERP System
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'ERP System',
            'slug' => Str::slug('ERP System'),
            'url' => 'https://resource.nwasco.net/erp',
            'department_id' => 7,
            'category_id' => 2,
            'description' => '',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'HTML, CSS, JavaScript, jQuery, PHP, Laravel, MySQL',
            'budget' => 5000000,
            'priority' => 'medium',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 13. ICT Infrastructure
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'ICT Infrastructure',
            'slug' => Str::slug('ICT Infrastructure'),
            'url' => 'https://resource.nwasco.net/network',
            'department_id' => 7,
            'category_id' => 1,
            'description' => '',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'CCNA',
            'budget' => 5000000,
            'priority' => 'high',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);

        // 14. Server Maintenance
        Project::Create([
            // 'strategy_objective_id' => 1,
            'title' => 'Server Maintenance',
            'slug' => Str::slug('Server Maintenance'),
            'url' => 'https://resource.nwasco.net/servers',
            'department_id' => 7,
            'category_id' => 1,
            'description' => '',
            'client' => 'NWASCO',
            'team_lead' => 1,
            'technologies' => 'Windows Servers, Networking',
            'budget' => 5000000,
            'priority' => 'high',
            'status' => 'work-in-progress',
            'user_id' => 1,
            'start_date' => '2025-01-25',
            'due_date' => '2025-01-30',
        ]);
    }
}
