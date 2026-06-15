<?php

use Illuminate\Database\Seeder;

use App\Models\Category;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

      // note this randonly places white space after some catagories, edited the db table to remove -ODD
        $data = [
            'cat1' => '3D Animation',
            'cat2' => 'Architectural',
            'cat3' => 'Art & Design',
            'cat4' => 'Business Support',
            'cat5' => 'e-commerce ',
            'cat6' => 'Educational',
            'cat7' => 'Entertainment',
            'cat8' => 'Fashion',
            'cat9' => 'Food & Dining ',
            'cat10' => 'Family Memory ',
            'cat11' => 'Fun & Games',
            'cat12' => 'Health & Medicine',
            'cat13' => 'Home & Garden',
            'cat14' => 'Informational',
            'cat15' => 'Inspirational',
            'cat16' => 'Movie trailer',
            'cat17' => 'Museum exhibit ',
            'cat18' => 'Music experience',
            'cat19' => 'News',
            'cat20' => 'NFT display',
            'cat21' => 'Product display',
            'cat22' => 'Promotional',
            'cat23' => 'Public service',
            'cat24' => 'Real estate ',
            'cat25' => 'Retail',
            'cat26' => 'Sports & Recreation',
            'cat27' => 'Trade exhibit',
            'cat28' => 'Transportation',
            'cat29' => 'Travel & Tourism',
            'cat30' => 'Video message',
        ];

        // $data = [
        //     'cat1' => 'AR Experimental',
        //     'cat2' => 'Audio Recordings',
        //     'cat3' => 'Background and Experience info',
        //     'cat4' => 'ARBlog',
        //     'cat5' => 'Book Summaries',
        //     'cat6' => 'Brochures',
        //     'cat7' => 'Cartoon',
        //     'cat8' => 'Case study',
        //     'cat9' => 'Charts',
        //     'cat10' => 'Comics',
        //     'cat11' => 'Comments',
        //     'cat12' => 'Commercials',
        //     'cat13' => 'Comparisons',
        //     'cat14' => 'Contests',
        //     'cat15' => 'Creative stories',
        //     'cat16' => 'Customer reviews',
        //     'cat17' => 'Data and statistics',
        //     'cat18' => 'Demo Reel',
        //     'cat19' => 'AR-book',
        //     'cat20' => 'Full videos',
        //     'cat21' => 'Giveaways',
        //     'cat22' => 'History',
        //     'cat23' => 'How-to guides',
        //     'cat24' => 'Illustrations',
        //     'cat25' => 'Infographics',
        //     'cat26' => 'Interviews',
        //     'cat27' => 'Serial video',
        //     'cat28' => 'Maps',
        //     'cat29' => 'Music videos',
        //     'cat30' => 'News',
        //     'cat31' => 'News releases',
        //     'cat32' => 'Newsletters',
        //     'cat33' => 'Personal bios',
        //     'cat34' => 'Galleries',
        //     'cat35' => 'Photos',
        //     'cat36' => 'Pin boards',
        //     'cat37' => 'ARcasts',
        //     'cat38' => 'Portfolio pieces',
        //     'cat39' => 'Predictions',
        //     'cat40' => 'Product Demos',
        //     'cat51' => 'Product or Service Information',
        //     'cat52' => 'PSAs or video PSAs',
        //     'cat53' => 'Quotes and Inspiration',
        //     'cat54' => '3d Model',
        //     'cat55' => '3d Animation',
        //     'cat56' => 'Personal AR Portal',
        //     'cat57' => 'Billboard',
        //     'cat58' => 'PrintAd',
        //     'cat59' => 'Facade Real Place'
        // ];

        $insert = [];

        foreach ($data as $_data){
            $insert[] = ['name' => $_data];
        }

        if(!Category::count()) {
            Category::insert($insert);
        }
    }
}
