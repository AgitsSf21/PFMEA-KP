<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;

class GenerateAccessRightsPdf extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'docs:access-rights-pdf';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate executive PDF documentation for User Access Rights and Approval Hierarchy';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Mengumpulkan data pengguna dan konfigurasi hak akses...');

        // Query key users relevant to PFMEA, DFMEA, QCPC, PICA & Administration
        $priorityUsernames = [
            'ajisatu',     // Super Admin
            'admin.l',     // Admin Learning
            'hadiid.p',    // Creator PFMEA (PEME)
            'dedy.s',      // Step 1 PFMEA (Section Head PEME)
            'jakaria',     // Step 2 PFMEA (Section Head Produksi)
            'riky.s',      // Step 3 PFMEA (Section Head PPIC)
            'teguh.n',     // Step 4 PFMEA & Step 2 PICA (Section Head QA)
            'ridwan.s',    // Step 5 PFMEA (Dept Head PE)
            'irfina.f',    // Step 6 PFMEA (Dept Head PEME)
            'ridwan.m',    // Creator DFMEA & Step 1 Checker (Product Engineering)
            'andreas.a',   // Creator DFMEA (Design Engineer)
            'andaru.d',    // Creator DFMEA (Design Engineer)
            'yohanes.y',   // Creator DFMEA (Design Engineer)
            'hafizh.s',    // Creator DFMEA (Design Engineer)
            'antony',      // Step 2 Final Approver DFMEA (Dept Head Product Engineering)
            'ghradika.a',  // Creator QCPC (Quality)
            'm.andika',    // Creator QCPC (Quality)
            'kurniawan.s', // Creator PICA (Quality Claim PIC)
            'juju.j',      // Creator PICA (Quality Claim PIC)
            'maulana.a',   // Step 1 PICA Check (Quality)
            'agung.b',     // Step 3 PICA Final Approver (Dept Head Quality)
            'rizky.ayu',   // Supervisor R&D / QCPC Approver
            'dealiftian',  // Supervisor QA / QCPC Approver
            'ardan',       // Department Head
            'wahyu.r',     // Department Head
            'pandu.a',     // Department Head PIC
        ];

        $usersCollection = User::with(['roles', 'department'])
            ->whereIn('username', $priorityUsernames)
            ->get();

        // Sort by defined priority order
        $sortedUsers = [];
        foreach ($priorityUsernames as $uname) {
            $found = $usersCollection->firstWhere('username', $uname);
            if ($found) {
                $special = null;
                if ($uname === 'hadiid.p') $special = 'Creator PFMEA';
                elseif (in_array($uname, ['ridwan.m', 'andreas.a', 'andaru.d', 'yohanes.y', 'hafizh.s'])) $special = 'Creator DFMEA';
                elseif (in_array($uname, ['ghradika.a', 'm.andika'])) $special = 'Creator QCPC';
                elseif (in_array($uname, ['kurniawan.s', 'juju.j'])) $special = 'Creator PICA';
                elseif (in_array($uname, ['dedy.s', 'jakaria', 'riky.s', 'teguh.n', 'ridwan.s', 'irfina.f'])) $special = 'Approver PFMEA';
                elseif ($uname === 'antony') $special = 'Approver DFMEA';
                elseif (in_array($uname, ['maulana.a', 'agung.b'])) $special = 'Approver PICA';

                $sortedUsers[] = [
                    'name' => $found->name,
                    'username' => $found->username,
                    'dept' => $found->department?->name ?? 'Operational',
                    'roles' => $found->roles->pluck('name')->toArray(),
                    'special_designation' => $special,
                ];
            }
        }

        $this->info('Merender PDF menggunakan DomPDF...');

        $pdf = Pdf::loadView('docs.access_rights_pdf', [
            'users' => $sortedUsers,
        ])
        ->setPaper('a4', 'portrait')
        ->setOption('isHtml5ParserEnabled', true)
        ->setOption('isRemoteEnabled', true);

        // Path penyimpanan
        $publicPath = public_path('docs/Matriks_Hak_Akses_dan_Role_Pengguna.pdf');
        $rootPath   = base_path('Matriks_Hak_Akses_dan_Role_Pengguna.pdf');

        if (!file_exists(dirname($publicPath))) {
            mkdir(dirname($publicPath), 0777, true);
        }

        $pdf->save($publicPath);
        $pdf->save($rootPath);

        $this->info("PDF Berhasil dibuat di:");
        $this->line("1. {$publicPath}");
        $this->line("2. {$rootPath}");
        $this->info("Akses browser via: http://pfmea.test/docs/Matriks_Hak_Akses_dan_Role_Pengguna.pdf");

        return 0;
    }
}
