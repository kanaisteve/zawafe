<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            SiteSettingSeeder::class,
            CountryRegionSeeder::class,
            CountrySeeder::class,
            ProvinceSeeder::class,
            DistrictSeeder::class,
            TimeZoneSeeder::class,
            LanguageSeeder::class,
            TribeSeeder::class,
            CitySeeder::class,
            CurrencySeeder::class,
            PaymentGatewaySeeder::class,
            PaymentMethodSeeder::class,
            // DocumentCategorySeeder::class,
            // FolderSeeder::class,
            InterestSeeder::class,
            SkillSeeder::class,
            SubSkillSeeder::class,
            EducationSeeder::class,
            PersonalAttributeSeeder::class,
            IndustrySeeder::class,
            // RegulationTypeSeeder::class,
            PolicyTypeSeeder::class,
            AbbreviationSeeder::class,
            KeyTermSeeder::class,
            BoardMemberSeeder::class,
            StakeholderCategorySeeder::class,
            StakeholderExpectationSeeder::class,
            StakeholderSeeder::class,
            // RiskSeeder::class,
            CoreValueSeeder::class,
            CoreFunctionSeeder::class,

            TaxAuthoritySeeder::class,
            // TaxCategorySeeder::class,
            AssetTypeSeeder::class,
            AssetCategorySeeder::class,
            DepartmentSeeder::class,

            AccountTypeSeeder::class,
            AccountCategorySeeder::class,
            AccountSeeder::class,
            // TransactionTypeSeeder::class,
            SageTransactionTypeSeeder::class,
            BudgetCategorySeeder::class,
            BudgetSeeder::class,
            BudgetTransactionSeeder::class,
            IncomeCategorySeeder::class,
            ExpenseCategorySeeder::class,
            GoalTypeSeeder::class,
            GoalSeeder::class,

            EventCategorySeeder::class,
            PartnerCategorySeeder::class,
            PartnerSeeder::class,
            
            // BusinessTypeSeeder::class,
            // BusinessSeeder::class,
            // ServiceSeeder::class,
            // TeamSeeder::class,
            // TestimonialSeeder::class,
            // BrandSeeder::class,
            // SupplierSeeder::class,
            // EmployeeSeeder::class,
            // ProductCategorySeeder::class,
            // ProductSeeder::class,
            // CustomerSeeder::class,
            ContactSeeder::class,
            // DocumentTypeSeeder::class,
            // ContentTypeSeeder::class,
            // PostTagSeeder::class,
            // PostCategory::class,
            // CallToActionSeeder::class,
            // SlideBannerSeeder::class,
            // MainActivitySeeder::class,
            // WebSectionSeeder::class,
            // WhyUsSeeder::class,
            WorkspaceSeeder::class,
            ProjectTypeSeeder::class,
            ProjectCategorySeeder::class,
            ProjectSeeder::class,
            TaskTypeSeeder::class,
            TaskCategorySeeder::class,
            TaskSeeder::class,
        ]);
    }
}
