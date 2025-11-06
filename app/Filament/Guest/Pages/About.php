<?php

namespace App\Filament\Guest\Pages;

use Filament\Pages\Page;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Fieldset;

class About extends Page
{
    protected string $view = 'filament.guest.pages.about';

    protected ?string $heading = '';
    
    public function aboutInfolist(Schema $schema): Schema
    {
        return $schema
            ->constantState([
                's1' => '15km, Jalan Klang-Banting,<br>Telok Panglima Garang (FIZ),<br>42507 Kuala Langat, Selangor Darul Ehsan, <strong>Malaysia</strong> <br><br> Amkor Technology Malaysia is part of Amkor Technology</p>',
                's2' => 'Our unique corporate culture is reflected in our main purpose: to use our collective talents and energies to achieve prosperity and fulfillment for our customers, our company and our people. <br><br><strong>Amkor Technology is an Equal Opportunity Employer.</strong>',
                's3' => 'Amkor provides a complete range of package solutions that address the unique challenges associated with powering the smart product revolution in applications. Putting the latest packaging technologies to work for you.',
                's4' => 'To serve the diverse needs of our world-class semiconductor manufacturers, Amkor offers more than 3000 different package formats and sizes. Packages range from traditional <a href="https://amkor.com/packaging/leadframe/" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#02829F] dark:hover:text-white dark:focus-visible:ring-[#02829F]">leadframe</a> ICs for through-hole and surface mounting, to those required in high pin count and high-density applications such as <a href="https://amkor.com/packaging/laminate/stacked-csp/" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#02829F] dark:hover:text-white dark:focus-visible:ring-[#02829F]">Stacked Die</a>, <a href="https://amkor.com/packaging/wafer-level-packaging/" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#02829F] dark:hover:text-white dark:focus-visible:ring-[#02829F]">wafer level</a>, <a href="https://amkor.com/technology/mems-and-sensors/" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#02829F] dark:hover:text-white dark:focus-visible:ring-[#02829F]">MEMS</a>, <a href="https://amkor.com/technology/optical-sensors/" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#02829F] dark:hover:text-white dark:focus-visible:ring-[#02829F]">Optical</a>, <a href="https://amkor.com/technology/flip-chip/" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#02829F] dark:hover:text-white dark:focus-visible:ring-[#02829F]">Flip Chip</a>, Through Silicon Via (<a href="https://amkor.com/technology/25d-3d-tsv/" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#02829F] dark:hover:text-white dark:focus-visible:ring-[#02829F]">TSV</a>) and <a href="https://amkor.com/technology/3d-stacked-die/" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#02829F] dark:hover:text-white dark:focus-visible:ring-[#02829F]">3D Packaging</a>.',
                'name' => 'MacBook Pro',
                'category' => [
                    'name' => 'Laptops',
                ],
                // ...
            ])
            ->components([

                Grid::make(3)
                    ->schema([
                        TextEntry::make('s1')->hiddenLabel()->html()
                            ->extraAttributes([
                                'class' => 'flex items-end h-full',
                            ]),

                        Section::make()
                            ->schema([
                                Fieldset::make('Product Line')->schema([Section::make([TextEntry::make('s3')->hiddenLabel()->html(), Section::make([TextEntry::make('s4')->hiddenLabel()->html(),]),])->columnSpanFull(),]),
                                Fieldset::make('About')->schema([Section::make([TextEntry::make('s2')->hiddenLabel()->html(),])->columnSpanFull(),]),
                            ])->columnSpan(2),
                    ]),


                // Grid::make(3)
                //     ->schema([
                //         Fieldset::make('Location')->schema([Section::make([TextEntry::make('s1')->hiddenLabel()->html(),]),]),
                //         Fieldset::make('About')->schema([Section::make([TextEntry::make('s2')->hiddenLabel()->html(),]),]),
                //         // Fieldset::make('Operation')->schema([Section::make([TextEntry::make('s3')->hiddenLabel()->html(),]),]),
                //         Fieldset::make('Product Line')->schema([Section::make([TextEntry::make('s3')->hiddenLabel()->html(), Section::make([TextEntry::make('s4')->hiddenLabel()->html(),]),]),]),
                //     ])
                // Fieldset::make('Product Line')->schema([Section::make([TextEntry::make('s4')->hiddenLabel()->html(),]),]),
            ]);
    }
}
