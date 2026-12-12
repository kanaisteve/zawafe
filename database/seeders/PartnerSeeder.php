<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Partner;
use Illuminate\Support\Str;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Partner 1
        Partner::Create([
            'partner_category_id' => 3,
            'name' => 'Action for Water',
            'slug' => Str::slug('Action for Water'),
            'initials' => 'AfW',
            'logo' => 'uploads/partners/action-for-water.png',
            'about' => 'Action for Water (AfW) is a Zambian non-profit organisation where water and development experts take action and advocate for better water resources management. Its vision is a water secure Zambia where water is managed equitably and sustainably for human well-being and socio-economic development. Action for Water is a LuWSI partner that supports and advocates for flexible, effective and innovative water governance and management.',
        ]);

        // 2. Partner 2
        Partner::Create([
            'partner_category_id' => 3,
            'name' => 'BORDA Zambia',
            'slug' => Str::slug('BORDA Zambia'),
            'initials' => 'BORDA',
            'logo' => 'uploads/partners/borda_zambia_office_rgb.png',
            'about' => 'The Bremen Overseas Research and Development Association Zambia (BORDA Zambia) is a Zambian civil society organisation specialised in the fields of sustainable environmental protection through development of integrative sanitation solutions in solid waste management, wastewater treatment, faecal sludge management and capacity building in operations, maintenance and management of sanitation projects. The organisation’s activities extend to all levels of interventions of fostering sustainable and attentive handling of natural resources, securing basic human rights and making neighbourhoods more liveable by strengthening social structures, developing and implementing on-site innovative approaches in order to promote project ownership thereby contribute towards the attainment of the Sustainable Development Goals (SDG\'s).',
        ]);

        // 3. Partner 3
        Partner::Create([
            'partner_category_id' => 2,
            'name' => 'Coca Cola Beverages Africa',
            'slug' => Str::slug('Coca Cola Beverages Africa'),
            'initials' => 'Coca Cola',
            'logo' => 'uploads/partners/coca-cola.png',
            'about' => 'Coca-Cola Beverages Africa (CCBA) is the  eighth largest Coca-Cola bottling partner worldwide and the biggest on the African continent serving 13 countries in sub-Saharan Africa. CCBA is leading the way as a responsible business in Africa by focusing on accelerating growth and social development in thier value chain and making clear commitments on waste, energy, water and land use.',
        ]);

        // 4. Partner 4
        Partner::Create([
            'partner_category_id' => 2,
            'name' => 'Drillers Association In Zambia',
            'slug' => Str::slug('Drillers Association In Zambia'),
            'logo' => 'uploads/partners/daz.png',
            'initials' => 'DAZ',
            'about' => 'Drillers Association of Zambia is a consortium that represents the interests of drilling companies. There are over 300 registered drilling companies in Zambia which has led to very high competition. Hence the need for an association that can make sure that drilling companies adhere to the groundwater regulations and provisions of the Water Resources Management Act which was adopted in 2011. DAZ also provides Water Resources Management Authority (WARMA) with monitoring data so as to analyse the groundwater situation.',
        ]);

        // 5. Partner 5
        Partner::Create([
            'partner_category_id' => 4,
            'name' => 'Deutsche Gesellschaft für Internationale Zusammenarbeit',
            'slug' => Str::slug('Deutsche Gesellschaft für Internationale Zusammenarbeit'),
            'initials' => 'GIZ',
            'logo' => 'uploads/partners/giz.png',
            'about' => 'The Deutsche Gesellschaft für Internationale Zusammenarbeit (GIZ) is the implementing agency of the German Federal Ministry for Economic Cooperation and Development and has been working in Zambia since 1966. GIZ has been involved in LuWSI from its inception supporting in the implementation of projects and the running of the secretariat.',
        ]);

        // 6. Partner 6
        Partner::Create([
            'partner_category_id' => 4,
            'name' => 'Habitat for Humanity Zambia',
            'slug' => Str::slug('Habitat for Humanity Zambia'),
            'logo' => 'uploads/partners/habitat-for-humanity.jpg',
            'about' => 'Habitat for Humanity Zambia is a Non-Profit, Non-Governmental Housing Organization whose mandate is to enable the low income families in Zambia access decent and affordable shelter. Habitat Zambia runs a number of programs to address the housing, water and sanitation needs in the country which include construction of housing for the vulnerable in society and installation of boreholes and water kiosks',
        ]);

        // 7. Partner 7
        Partner::Create([
            'partner_category_id' => 2,
            'name' => 'Lusaka Water And Sewerage Company',
            'slug' => Str::slug('Lusaka Water And Sewerage Company'),
            'initials' => 'LWSC',
            'logo' => 'uploads/partners/lwsc.png',
            'about' => 'Lusaka Water and Sewerage Company (LWSC) is a Commercial Water Utility providing water and sanitation services to Lusaka Province. The Company was established in 1988 under the Companies Act and commenced operations in 1990. LWSC aims to provide quality water and sanitation services at a commercially and environmentally sustainable level to the delight of customers and other stakeholders. LWSC is involved in the Wellfield Protection Projects and the Education and Awareness campaign being done under LuWSI.',
        ]);

        // 8. Partner 8
        Partner::Create([
            'partner_category_id' => 1,
            'name' => 'Lusaka City Council',
            'slug' => Str::slug('Lusaka City Council'),
            'initials' => 'LCC',
            'logo' => 'uploads/partners/lusaka-city.png',
            'about' => 'Lusaka City Council (LCC) is a corporate body and agent of central government that provides services to residents of Lusaka city under the Local Government Act CAP 281 of 1991. LCC provides services in order to improve the quality of life for residents, workers, visitors or business owners in the City of Lusaka. LCC is a LuWSI partner that is committed to water security.',
        ]);

        // 9. Partner 9
        Partner::Create([
            'partner_category_id' => 1,
            'name' => 'National Water Supply and Sanitation Council',
            'slug' => Str::slug('National Water Supply and Sanitation Council'),
            'initials' => 'NWASCO',
            'logo' => 'uploads/partners/nwasco.png',
            'about' => 'The National Water Supply and Sanitation Council (NWASCO) was established by the Water Supply and Sanitation Act No. 28 of 1997, to regulate water providers for efficiency and sustainability of water supply and sanitation service provision. NWASCO has a role of ensuring safe, affordable and sustainable water supply and sanitation services for all. As a LuWSI partner, NWASCO is hosting the LuWSI secretariat and is involved in all LuWSI Projects.',
        ]);

        // 10. Partner 10
        Partner::Create([
            'partner_category_id' => 2,
            'name' => 'Natural Valley Limited',
            'slug' => Str::slug('Natural Valley Limited'),
            'logo' => 'uploads/partners/manzi-valley.png',
            'about' => 'Natural Valley Ltd is a bottled water manufacturer and distributor. It was established in 2000, with the aim of providing an exceptional hydration and refreshment experience through its bottled water. It is the producer of the renowned bottled water MANZIVALLEY® which was one of the first bottled water products in Zambia and is the leading product on the Zambian bottle water market. Natural Valley Ltd is committed to be a financially successful company that is a premier provider of highest quality products and services, with a commitment to total customer satisfaction and contribution towards improvement of our society and environment',
        ]);

        // 11. Partner 11
        Partner::Create([
            'partner_category_id' => 3,
            'name' => 'NGO WASH Forum',
            'slug' => Str::slug('NGO WASH Forum'),
            'logo' => 'uploads/partners/ngo-wash-forum.png',
            'about' => 'The Zambia NGO WASH FORUM is a membership network of NGOs and CSOs working in water, sanitation and hygiene in Zambia. Since its inception in 2007, the Forum’s mandate has been to influence and support improved and sustainable service delivery of water, sanitation and hygiene facilities through advocacy and strengthening civil society participation and coordination. The Zambia NGO WASH Forum seeks to influence and support improved performance of the water and sanitation sector for equitable and sustainable service delivery in Zambia.',
        ]);

        // 12. Partner 12
        Partner::Create([
            'partner_category_id' => 4,
            'name' => 'OXFAM',
            'slug' => Str::slug('OXFAM'),
            'logo' => 'uploads/partners/oxfam.png',
            'about' => 'Oxfam has been active in Zambia since the early 1980s and its goal is to reduce poverty and inequality by transforming Zambia’s growth model in favour of people living in poverty and significantly advance women’s rights. Working with partners and stakeholders through networks Oxfam in Zambia direction for work is set in four domains of change; Agriculture, Resource Governance, Women\'s Rights and Humanitarian preparedness and response.',
        ]);

        // 13. Partner 13
        Partner::Create([
            'partner_category_id' => 3,
            'name' => 'Plant A Million Zambia',
            'slug' => Str::slug('Plant A Million Zambia'),
            'logo' => 'uploads/partners/plant-a-million-zambia.png',
            'about' => 'Plant A Million Zambia is an organisation tackling deforestation and climate change by planting trees and fighting poverty through economic empowerment of communities. The work pillars are centred around the 3Es: 1. Education – change starts with knowledge 2. Economy - value chains around plants, and 3. Ecology - water protection for living, drinking, agriculture, and energy). The mission is greening Zambia and leaving a lasting impact for our future our children and youth.',
        ]);

        // 14. Partner 14
        Partner::Create([
            'partner_category_id' => 3,
            'name' => 'People\'s Process on Housing and Poverty in Zambia',
            'slug' => Str::slug('People\'s Process on Housing and Poverty in Zambia'),
            'logo' => 'uploads/partners/people-process-on-housing-and-poverty-in-zambia.png',
            'about' => 'People\'s Process on Housing and Poverty in Zambia (PPHPZ) was established in 2005 to support the work of the Zambia Homeless and Poor People’s Federation (ZHPPF); a grassroots movement of people living in informal settlements. The PPHPZ-ZHPPF alliance strives to empower grassroots communities have access to decent and affordable land, housing, basic services including water and sanitation and promote sustainable livelhoods. Through its work, the alliance has supported over 1,000 households gain access to decent and affordable water and sanitation services through its community-led water and sanitation interventions.',
        ]);

        // 15. Partner 15
        Partner::Create([
            'partner_category_id' => 4,
            'name' => 'ROCKBlue',
            'slug' => Str::slug('ROCKBlue'),
            'logo' => 'uploads/partners/rockblue.png',
            'about' => 'ROCKBlue is a South African Based non –profit organization registered in the United States and South Africa. They focus on the provision of water and sanitation in large population centers of the developing world and making a serious contribution to SDG 6. They are currently working in five countries, with 18 towns/cities. ROCKBlue provides management-level advisory and mentorship support to their partners.',
        ]);

        // 16. Partner 16
        Partner::Create([
            'partner_category_id' => 3,
            'name' => 'Sunshine Group Zambia',
            'slug' => Str::slug('Sunshine Group Zambia'),
            'logo' => 'uploads/partners/sunshine-zambia.png',
            'initials' => 'SGZ',
            'about' => 'Sunshine Group Zambia (SGZ) dreams of zero waste towns and cities throughout Zambia. The vision of Sunshine group Zambia is to Create Zero Waste Living Spaces throughout Zambia by 2030 and targets to hit 100 000kgs of recyclable waste. SGZ hopes to create a platform that seeks to bring together government, academics, scientists, sector experts and youths to discuss environmental sustainability mainstreaming as a solution to land degradation, improved solid waste management and climate change, in the context of 7NDP and 2030 Sustainable Development Goals. SGZ is managing solid waste in the Zambia Agricultural and Commercial Show Society grounds as part of their research work to improve the waste management sector. SGZ plans on ensuring that solid waste particularly plastic waste (PET, HDPE and LDPE) is not burnt or taken to Chunga damp site through the point gen waste sorting program (Waste Transfer Stations). SGZ major objectives are: to ensure recyclable waste DOES NOT end up at the Chunga Dump Site or burnt; Promote the best practices of sustainable solid waste management and Bridge the existing gaps in the solid waste management sector',
        ]);

        // 17. Partner 17
        Partner::Create([
            'partner_category_id' => 4,
            'name' => 'The Nature Conservancy',
            'slug' => Str::slug('The Nature Conservancy'),
            'logo' => 'uploads/partners/the-nature-conservancy.png',
            'about' => 'The Nature Conservancy (TNC) is the leading conservation organization working in Zambia and in more than 70 countries to conserve the lands and waters on which all life depends. TNC envisions a world where the diversity of life thrives, and people act to conserve nature for its own sake and its ability to fulfil our needs and enrich our lives. TNC has collaborated with LuWSI to promote water security in Lusaka.',
        ]);

        // 18. Partner 18
        Partner::Create([
            'partner_category_id' => 1,
            'name' => 'The University of Zambia',
            'slug' => Str::slug('The University of Zambia'),
            'logo' => 'uploads/partners/unza.png',
            'initials' => 'UNZA',
            'about' => 'The University of Zambia (UNZA) is the oldest and largest university in Zambia. LuWSI has collaborated with UNZA through the Integrated Water Resources Management Unit and the Department of Geography and Environmental Studies. The Department is part of the multidisciplinary Future Resilience in Cities and Lands (FRACTAL) project. It is through UNZA that LuWSI is linked to FRACTAL. UNZA as a LuWSI partner is involved in knowledge management and capacity building.',
        ]);

        // 19. Partner 19
        Partner::Create([
            'partner_category_id' => 4,
            'name' => 'United Nations Children\'s Fund',
            'slug' => Str::slug('United Nations Children\'s Fund'),
            'logo' => 'uploads/partners/unicef.png',
            'initials' => 'UNICEF',
            'about' => 'The United Nations Children\'s Fund (UNICEF) is a United Nations (UN) programme that provides humanitarian and developmental assistance to children and mothers in developing countries. UNICEF defends the rights of every child across the globe. UNICEF is a LuWSI partner that is concerned about limited access to water and sanitation facilities by children. The rights of children are being disregarded when they have the colossal task of collecting water, which is a high cost with far reaching effects on them. This is because water collection can take time away from their education and sometimes even prevent their attending school altogether. When the children do attend school, water and sanitation facilities are often poor. A lack of access to clean and safe water leads to diseases like diarrhoea and cholera, among others. The task of collecting water can also affect the health of the whole family and particularly of children. When water is collected from a safe source, the fact that it has to be transported and stored increases the risk of faecal contamination by the time it is consumed.',
        ]);

        // 20. Partner 20
        Partner::Create([
            'partner_category_id' => 3,
            'name' => 'Village Water Zambia',
            'slug' => Str::slug('Village Water Zambia'),
            'logo' => 'uploads/partners/vwz.png',
            'about' => 'Village Water Zambia is a non-governmental organisation (NGO) that centres on water, sanitation, health and livelihoods in the rural and peri-urban communities and schools in Zambia. Village Water Zambia is a LuWSI partner that seeks to make safe water accessible to poor people by facilitating and increasing access to reliable, safe, clean, drinking water supply and sanitation facilities',
        ]);

        // 21. Partner 21
        Partner::Create([
            'partner_category_id' => 4,
            'name' => 'WaterAid Zambia',
            'slug' => Str::slug('WaterAid Zambia'),
            'logo' => 'uploads/partners/water_aid.png',
            'about' => 'WaterAid is an international independent organisation dedicated exclusively to the provision of safe domestic water supply, sanitation and hygiene education to the world\'s poorest. WaterAid works with their partners to realise their vision of a world where everyone has access to these basic human rights. These basic human rights underpin health, education and livelihoods and form the first, essential step in overcoming poverty. WaterAid works with local partners, who understand local issues, and provide them with the skills and support to help communities set up and manage practical and sustainable projects that meet their real needs. WaterAid also works locally and internationally to influence policy and practice and ensure water and sanitation\'s vital role in reducing poverty is recognised.',
        ]);

        // 22. Partner 22
        Partner::Create([
            'partner_category_id' => 4,
            'name' => 'Water and Sanitation for the Urban Poor',
            'initials' => 'WSUP',
            'slug' => Str::slug('Water and Sanitation for the Urban Poor'),
            'logo' => 'uploads/partners/water_aid.png',
            'about' => 'Water and Sanitation for the Urban Poor Water and Sanitation for the Urban Poor is an organisation working in Zambia with water companies, service providers and governing bodies to improve access to safe water and sanitation for urban communities. WSUP\'s goal is to mobilise more resources that will benefit residents in the lowest-income urban areas. This includes public and private investment and improving the targeting and effectiveness of large-scale investment by international organisations',
        ]);

        // 23. Partner 23
        Partner::Create([
            'partner_category_id' => 3,
            'name' => 'Water and Sanitation Association of Zambia',
            'slug' => Str::slug('Water and Sanitation Association of Zambia'),
            'logo' => 'uploads/partners/wasaza.png',
            'initials' => 'WASAZA ',
            'about' => 'The Water and Sanitation Association of Zambia (WASAZA) was established IN 1999 with the vision of achieving a well-managed and efficient water and sanitation sector with competent water professionals and researchers. WASAZA has played a pivotal role in advocating for the development, effective management and scale-up of water and sanitation technologies in urban, peri-urban, and rural communities of Zambia. WASAZA is a LuWSI Partner who aims to be a pioneer in enhancing capacity in the water sector through training, collaboration, networking, and research.',
        ]);

        // 24. Partner 24
        Partner::Create([
            'partner_category_id' => 3,
            'name' => 'Women for Change',
            'slug' => Str::slug('Women for Change'),
            'logo' => 'uploads/partners/wfc.png',
            'initials' => 'WfC ',
            'about' => 'Women for Change (WfC) is a Zambian gender-focused non-governmental organisation (NGO) which works with rural communities, especially women and children in order to contribute towards sustainable development. WfC is a LuWSI partner that sees the need to improve the quality of life for women and girls and so demand that they have their basic rights such as access to adequate clean water',
        ]);

        // 25. Partner 25
        Partner::Create([
            'partner_category_id' => 4,
            'name' => 'World Wide Fund for Nature',
            'slug' => Str::slug('World Wide Fund for Nature'),
            'logo' => 'uploads/partners/wwf.jpg',
            'initials' => 'WWF ',
            'about' => 'World Wide Fund for Nature (WWF) Zambia was established in 1962 to support conservation of natural resources in Zambia. WWF has a vision to secure the environment, natural resources and biodiversity in Zambia and ensure sustainable management of these for people and nature. Thus they have collaborated with LuWSI in their mission to conserve Zambia\'s biodiversity upon which the nation\'s economy and livelihoods largely depend',
        ]);

        // 26. Partner 26
        Partner::Create([
            'partner_category_id' => 1,
            'name' => 'Zambia Environmental Management Agency',
            'slug' => Str::slug('Zambia Environmental Management Agency'),
            'logo' => 'uploads/partners/zema.png',
            'initials' => 'ZEMA ',
            'about' => 'Zambia Environmental Management Agency (ZEMA) is an independent environmental regulator and coordinating agency, established through an Act of Parliament, the Environmental Management Act no 12 of 2011. It is mandated to do all such things as are necessary to protect the environment and control pollution, so as to provide for the health and welfare of persons, animals, plants and the environment.',
        ]);

        // 27. Partner 27
        Partner::Create([
            'partner_category_id' => 2,
            'name' => 'Zambian Breweries Plc',
            'slug' => Str::slug('Zambian Breweries Plc'),
            'logo' => 'uploads/partners/zb.png',
            'initials' => 'ZB ',
            'about' => 'Zambian Breweries Plc produces clear beers such as Mosi, Castle, Carling Black Label and Eagle as well as the Coca-Cola brands. ZB is a LuWSI partner that is committed to the protection of nature, demonstrated by its preservation of the Itawa Springs in Ndola. ZB is also working to create a Better World through its Manja Pamodzi initiative to clean up packaging waste in Lusaka, partnering with LuWSI, Lusaka City Council, Millennium Challenge Account, ZEMA and others.',
        ]);

        // 28. Partner 28
        Partner::Create([
            'partner_category_id' => 2,
            'name' => 'Zambia Association of Manufacturers',
            'slug' => Str::slug('Zambia Association of Manufacturers'),
            'logo' => 'uploads/partners/zam.jpg',
            'initials' => 'ZAM',
            'about' => '',
        ]);

        // 29. Partner 29
        Partner::Create([
            'partner_category_id' => 1,
            'name' => 'Zambia Institute of Mass Communication',
            'slug' => Str::slug('Zambia Institute of Mass Communication'),
            'logo' => 'uploads/partners/zamcom.png',
            'initials' => 'ZAMCOM',
            'about' => 'The Zambia institute of Mass Communication (ZAMCOM) is an independent professional media training institute that provides excellent communication and media professional standards and skills. ZAMCOM effectively uses the media and renders support for the realization of national, cultural, economic, social and political development goals including access to adequate safe water. ZAMCOM has trained a group of journalists, the WASHE Network, who have the right skills and knowledge to report efficiently on issues in the water sector.',
        ]);

        // 30. Partner 30
        Partner::Create([
            'partner_category_id' => 2,
            'name' => 'Zambia Chamber of Commerce and Industry',
            'slug' => Str::slug('Zambia Chamber of Commerce and Industry'),
            'logo' => 'uploads/partners/zcci.png',
            'initials' => 'ZACCI',
            'about' => 'The Zambia Chamber of Commerce and Industry (ZACCI) represent several thousand businesses in the country in various sizes and sectors. ZACCI offers a range of services to its members and represents private sector interests in continuous dialogue with government for the benefit of Zambia’s business community as a whole. As a partner of LuWSI, ZACCI co-hosts the Zambia National Water Stewardship Award.',
        ]);

        // 31. Partner 31
        Partner::Create([
            'partner_category_id' => 3,
            'name' => 'Zambia WASHE Advocacy Network',
            'slug' => Str::slug('Zambia WASHE Advocacy Network'),
            'logo' => 'uploads/partners/zambia_washe.jpg',
            'about' => 'The Zambia WASHE Advocacy Network is Non-Governmental Organization implementing Water Sanitation and Hygiene Education in Zambia. Since its inception in 2013, ZAWN has been implementing Hygiene Promotion activities in schools and Rural/Urban Communities to improve Sanitation and Hygiene behavior Change among Communities; this has been done through advocacy and strengthening Community Engagement in Hygiene Promotion and fully participate. The Zambia WASHE Advocacy Network, intend to support improved Water Sanitation and Hygiene Promotion by 2030 agenda in Zambia and beyond.',
        ]);
    }
}
