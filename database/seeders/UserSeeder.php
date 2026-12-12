<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::where('slug', 'admin')->first();
        $super_admin = Role::where('slug', 'super-admin')->first();
        $director = Role::where('slug', 'director')->first();

        $m_e_officer = Role::where('slug', 'monitoring-and-evaluation-officer')->first();
        $communications_officer = Role::where('slug', 'communications-officer')->first();

        $compliance_officer = Role::where('slug', 'compliance-officer')->first();
        $legal_officer = Role::where('slug', 'legal-officer')->first();
        $finance_manager = Role::where('slug', 'finance-manager')->first();
        $it_manager = Role::where('slug', 'it-manager')->first();

        $operations = Role::where('slug', 'chief-operating-officer')->first();
        $customer_service = Role::where('slug', 'customer-service')->first();
        $marketing = Role::where('slug', 'marketing')->first();
        $sales = Role::where('slug', 'sales')->first();

        $student = Role::where('slug', 'student')->first();
        $instructor = Role::where('slug', 'instructor')->first();
        $participant = Role::where('slug', 'participant')->first();
        $sponsor = Role::where('slug', 'sponsor')->first();
        $partner = Role::where('slug', 'partner')->first();
        $exhibitor = Role::where('slug', 'exhibitor')->first();
        $speaker = Role::where('slug', 'speaker')->first();

        // 1. support@kanaitech.com
        $kanai = User::create([
            'name' => 'Kanai Wamulwange',
            'first_name' => 'Kanai',
            'last_name' => 'Wamulwange',
            'email' => 'support@kanaitech.com',
            'phone' => '975651046',
            'password' => Hash::make('@password22'),
            'company' => 'Kanai Technologies',
            'job_title' => 'Software Engineer',
            'nrc_number' => '341905/82/1',
            'dob' => '1994-09-24',
            'address' => 'Plot 2403/M/L',
            'street' => '1st Street',
            'area' => 'Ibex Hill',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            'about' => 'Hi, I\'m Kanai. I\'m the developer behind Kisu Loans and spend most of my days building the system and thinking of ways provide great insightful content. I enjoy spending time with my loved ones, staying active through fitness, and pursuing opportunities for personal growth through learning.',
            'website' => 'https://www.kanaitech.com/',
            'linkedin' => 'https://www.linkedin.com/in/kanai-steve-wamulwange-341905821/',
            'github' => 'https://github.com/kanaisteve',
            // 'photo' => 'uploads/employees/',
        ]);

        $kanai->assignRole($super_admin);

        Profile::create([
            'user_id' => $kanai->id,
        ]);

        // 2. khara@luwsi.org
        $director_gen = User::create([
            'name' => 'Kasenga Hara',
            'first_name' => 'Kasenga',
            'last_name' => 'Hara',
            'email' => 'khara@nwasco.org.zm',
            'phone' => '766192299',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Acting Coordinator',
            'address' => 'Plot 164',
            'street' => 'Mulombwa',
            'area' => 'Rhodes Park',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            'photo' => 'uploads/employees/kasenga_hara.jpg',
        ]);

        $director_gen->assignRole($director);

        Profile::create([
            'user_id' => $director_gen->id,
        ]);

        // 3. sandra@luwsi.org
        $sandra = User::create([
            'name' => 'Sandra Ngozo',
            'first_name' => 'Sandra',
            'last_name' => 'Ngozo',
            'email' => 'sandra@luwsi.org',
            'phone' => '766196669',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Monitoring & Evaluation Officer',
            'address' => 'Plot 164',
            'street' => 'Mulombwa',
            'area' => 'Rhodes Park',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            'photo' => '',
        ]);

        $sandra->assignRole($m_e_officer);

        Profile::create([
            'user_id' => $sandra->id,
        ]);

        // 4. memory@luwsi.org
        $memory = User::create([
            'name' => 'Memory Phiri',
            'first_name' => 'Memory',
            'last_name' => 'Phiri',
            'email' => 'memory@luwsi.org',
            'phone' => '777196779',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Communications Officer',
            'address' => 'Plot 164',
            'street' => 'Mulombwa',
            'area' => 'Rhodes Park',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            'photo' => '',
        ]);

        $memory->assignRole($communications_officer);

        Profile::create([
            'user_id' => $memory->id,
        ]);

        // 5. participant@luwsi.org
        $participant_user = User::create([
            'name' => 'LuWSI Participant',
            'first_name' => 'LuWSI',
            'last_name' => 'Participant',
            'email' => 'participant@luwsi.org',
            'phone' => '953337799',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'LuWSI Participant',
            'address' => 'Plot 2503/M/L',
            'street' => '1st Street',
            'area' => 'Ibex Hill',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            'platform' => 'zawafe',
        ]);

        $participant_user->assignRole($participant);

        Profile::create([
            'user_id' => $participant_user->id,
        ]);

        // 6. student@luwsi.org
        $local_student_reg = User::create([
            'name' => 'Local Student',
            'first_name' => 'Local',
            'last_name' => 'Student',
            'email' => 'student@luwsi.org',
            'phone' => '75514754',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Student',
            'address' => 'Plot 2503/M/L',
            'street' => '1st Street',
            'area' => 'Ibex Hill',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            // 'photo' => 'uploads/employees/',
        ]);

        $local_student_reg->assignRole($student);

        Profile::create([
            'user_id' => $local_student_reg->id,
        ]);

        // 7. sponsor@luwsi.org
        $luwsi_sponsor = User::create([
            'name' => 'LuWSI Sponsor',
            'first_name' => 'LuWSI',
            'last_name' => 'Sponsor',
            'email' => 'sponsor@luwsi.org',
            'phone' => '77518090',
            'password' => Hash::make('@password25'),
            'company' => 'LuWSI',
            'job_title' => 'LuWSI Sponsor',
            'address' => 'Plot 2503/M/L',
            'street' => '1st Street',
            'area' => 'Ibex Hill',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            // 'photo' => 'uploads/employees/',
        ]);

        $luwsi_sponsor->assignRole($sponsor);

        Profile::create([
            'user_id' => $luwsi_sponsor->id,
        ]);

        // 8. partner@luwsi.org
        $luwsi_partner = User::create([
            'name' => 'LuWSI Partner',
            'first_name' => 'LuWSI',
            'last_name' => 'Partner',
            'email' => 'partner@luwsi.org',
            'phone' => '77514994',
            'password' => Hash::make('@password25'),
            'company' => 'LuWSI',
            'job_title' => 'LuWSI Partner',
            'address' => 'Plot 2503/M/L',
            'street' => '1st Street',
            'area' => 'Ibex Hill',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            // 'photo' => 'uploads/employees/',
        ]);

        $luwsi_partner->assignRole($partner);

        Profile::create([
            'user_id' => $luwsi_partner->id,
        ]);

        // 9. exhibitor@luwsi.org
        $luwsi_exhibitor = User::create([
            'name' => 'LuWSI Exhibitor',
            'first_name' => 'LuWSI',
            'last_name' => 'Exhibitor',
            'email' => 'exhibitor@luwsi.org',
            'phone' => '77514754',
            'password' => Hash::make('@password25'),
            'company' => 'LuWSI',
            'job_title' => 'LuWSI Exhibitor',
            'address' => 'Plot 2503/M/L',
            'street' => '1st Street',
            'area' => 'Ibex Hill',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            // 'photo' => 'uploads/employees/',
        ]);

        $luwsi_exhibitor->assignRole($exhibitor);

        Profile::create([
            'user_id' => $luwsi_exhibitor->id,
        ]);

        // 10. speaker@luwsi.org
        $luwsi_speaker = User::create([
            'name' => 'LuWSI Speaker',
            'first_name' => 'LuWSI',
            'last_name' => 'Speaker',
            'email' => 'speaker@luwsi.org',
            'phone' => '77512233',
            'password' => Hash::make('@password25'),
            'company' => 'LuWSI',
            'job_title' => 'LuWSI Speaker',
            'address' => 'Plot 2503/M/L',
            'street' => '1st Street',
            'area' => 'Ibex Hill',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            // 'photo' => 'uploads/employees/',
        ]);

        $luwsi_speaker->assignRole($speaker);

        Profile::create([
            'user_id' => $luwsi_speaker->id,
        ]);

        // 11. finance@luwsi.org
        $fin = User::create([
            'name' => 'Chongo Chileshe',
            'first_name' => 'Chongo',
            'last_name' => 'Chileshe',
            'email' => 'finance@luwsi.org',
            'phone' => '766192299',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Finance and Administration Manager',
            'address' => 'Plot 164',
            'street' => 'Mulombwa',
            'area' => 'Rhodes Park',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            'photo' => 'uploads/employees/chongo_chileshe.jpg',
        ]);

        $fin->assignRole($finance_manager);

        Profile::create([
            'user_id' => $fin->id,
        ]);

        // 12. operations@luwsi.org
        $ops = User::create([
            'name' => 'Operations Officer',
            'first_name' => 'Operations',
            'last_name' => 'Officer',
            'email' => 'operations@luwsi.org',
            'phone' => '763231465',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Operations Officer',
            'address' => 'Plot 94',
            'street' => 'Mulombwa',
            'area' => 'Rhodes Park',
            'town' => 'Lusaka',
            'country' => 'Zambia',
        ]);

        $ops->assignRole($operations);

        Profile::create([
            'user_id' => $ops->id,
        ]);

        // 13. ict@luwsi.org
        $ict = User::create([
            'name' => 'ICT Officer',
            'first_name' => 'ICT',
            'last_name' => 'Officer',
            'email' => 'ict@luwsi.org',
            'phone' => '763299465',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Operations Officer',
            'address' => 'Plot 94',
            'street' => 'Mulombwa',
            'area' => 'Rhodes Park',
            'town' => 'Lusaka',
            'country' => 'Zambia',
        ]);

        $ict->assignRole($it_manager);

        Profile::create([
            'user_id' => $ict->id,
        ]);

        // 14. compliance@luwsi.org
        $compliance = User::create([
            'name' => 'Compliance Officer',
            'first_name' => 'Compliance',
            'last_name' => 'Officer',
            'email' => 'compliance@luwsi.org',
            'phone' => '763231465',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Compliance Officer',
            'address' => 'Plot 2503/M/L',
            'street' => '1st Street',
            'area' => 'Ibex Hill',
            'town' => 'Lusaka',
            'country' => 'Zambia',
        ]);

        $compliance->assignRole($compliance_officer);

        Profile::create([
            'user_id' => $compliance->id,
        ]);

        // 15. sales@luwsi.org
        $sales_officer = User::create([
            'name' => 'Sales Manager',
            'first_name' => 'Sales',
            'last_name' => 'Manager',
            'email' => 'sales@luwsi.org',
            'phone' => '763269469',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Sales Manager',
            'address' => 'Plot 64',
            'street' => '1st Street',
            'area' => 'Salama Paark',
            'town' => 'Lusaka',
            'country' => 'Zambia',
        ]);

        $sales_officer->assignRole($sales);

        Profile::create([
            'user_id' => $sales_officer->id,
        ]);

        // 16. marketing@luwsi.org
        $marketing_officer = User::create([
            'name' => 'Marketing Officer',
            'first_name' => 'Marketing',
            'last_name' => 'Manager',
            'email' => 'marketing@luwsi.org',
            'phone' => '763277669',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Sales Manager',
            'address' => 'Plot 14',
            'street' => '1st Street',
            'area' => 'Salama Paark',
            'town' => 'Lusaka',
            'country' => 'Zambia',
        ]);

        $marketing_officer->assignRole($marketing);

        Profile::create([
            'user_id' => $marketing_officer->id,
        ]);

        //17. customercare@luwsi.org
        $customer_care = User::create([
            'name' => 'Customer Care',
            'first_name' => 'Customer',
            'last_name' => 'Care',
            'email' => 'customercare@luwsi.org',
            'phone' => '75515755',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Customer Service Manager',
            'address' => 'Plot 2503/M/L',
            'street' => '1st Street',
            'area' => 'Ibex Hill',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            // 'photo' => 'uploads/employees/',
        ]);

        $customer_care->assignRole($customer_service);

        Profile::create([
            'user_id' => $customer_care->id,
        ]);

        //18. instructor@luwsi.org
        $luwsi_instructor = User::create([
            'name' => 'LuWSI Instructor',
            'first_name' => 'LuWSI',
            'last_name' => 'Instructor',
            'email' => 'instructor@luwsi.org',
            'phone' => '75515111',
            'password' => Hash::make('@password25'),
            'company' => 'Lusaka Water Security Initiative',
            'job_title' => 'Instructor',
            'address' => 'Plot 2503/M/L',
            'street' => '1st Street',
            'area' => 'Ibex Hill',
            'town' => 'Lusaka',
            'country' => 'Zambia',
            // 'photo' => 'uploads/employees/',
        ]);

        $luwsi_instructor->assignRole($instructor);

        Profile::create([
            'user_id' => $luwsi_instructor->id,
        ]);
    }
}
