<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Controller utama portofolio.
 * Semua data disimpan dalam array PHP (tanpa database).
 */
class PortfolioController extends Controller
{
    /**
     * Data profil yang dipakai di seluruh halaman.
     *
     * @return array<string, mixed>
     */
    private function profile(): array
    {
        return [
            'name' => 'Muhammad Aulia',
            'profession' => 'Mahasiswa Teknik Informatika',
            'tagline' => 'Cybersecurity Enthusiast | IoT Explorer',
            'description' => 'Saya adalah mahasiswa Teknik Informatika yang saat ini sedang mengampu pendidikan di Universitas Malikussaleh. Saya adalah seorang mahasiswa yang memiliki minat pada Cybersecurity, Linux, Networking, Python, dan Internet of Things. Saat ini saya sedang membangun fondasi pengetahuan dan pengalaman melalui pembelajaran mandiri, sertifikasi, serta eksplorasi berbagai bidang teknologi.',
            'email' => 'muhammad.240170144@mhs.unimal.ac.id',
            'phone' => '+62 812-XXXX-XXXX',
        ];
    }

    /**
     * Daftar minat teknologi untuk halaman About.
     *
     * @return list<array{title: string, description: string, icon: string}>
     */
    private function interests(): array
    {
        return [
            [
                'title' => 'Cybersecurity',
                'description' => 'Keamanan informasi, analisis risiko, dan praktik pertahanan sistem.',
                'icon' => 'shield',
            ],
            [
                'title' => 'Linux',
                'description' => 'Administrasi sistem, command line, dan lingkungan pengembangan.',
                'icon' => 'terminal',
            ],
            [
                'title' => 'Networking',
                'description' => 'Konsep jaringan, protokol, dan konfigurasi dasar.',
                'icon' => 'network',
            ],
            [
                'title' => 'Python',
                'description' => 'Otomasi, scripting, dan pemecahan masalah pemrograman.',
                'icon' => 'code',
            ],
            [
                'title' => 'IoT',
                'description' => 'Mikrokontroler, sensor, dan integrasi perangkat pintar.',
                'icon' => 'chip',
            ],
        ];
    }

    /**
     * Timeline perjalanan belajar.
     *
     * @return list<array{year: string, events: list<string>}>
     */
    private function timeline(): array
    {
        return [
            [
                'year' => '2024',
                'events' => [
                    'Mulai mempelajari python',
                ],
            ],
            [
                'year' => '2025',
                'events' => [
                    'Mulai mendalami Linux',
                ],
            ],
            [
                'year' => '2026',
                'events' => [
                    'Mengikuti ISC2 Certified in Cybersecurity',
                ],
            ],
        ];
    }

    /**
     * Daftar skill dengan progress (0-100).
     *
     * @return list<array{name: string, level: int, icon: string}>
     */
    private function skillItems(): array
    {
        return [
            ['name' => 'HTML', 'level' => 80, 'icon' => 'html'],
            ['name' => 'CSS', 'level' => 75, 'icon' => 'css'],
            ['name' => 'JavaScript', 'level' => 70, 'icon' => 'javascript'],
            ['name' => 'PHP', 'level' => 72, 'icon' => 'php'],
            ['name' => 'Laravel', 'level' => 68, 'icon' => 'laravel'],
            ['name' => 'Python', 'level' => 70, 'icon' => 'python'],
            ['name' => 'Linux', 'level' => 65, 'icon' => 'linux'],
            ['name' => 'Networking', 'level' => 60, 'icon' => 'network'],
            ['name' => 'Cybersecurity Fundamentals', 'level' => 55, 'icon' => 'shield'],
            ['name' => 'IoT Fundamentals', 'level' => 50, 'icon' => 'chip'],
        ];
    }

    /**
     * Kartu pembelajaran / portofolio .
     *
     * @return list<array{title: string, description: string, icon: string}>
     */
    private function projectItems(): array
    {
        return [
            [
                'title' => 'Cybersecurity Learning Journey',
                'description' => 'Mempelajari dasar-dasar keamanan siber, keamanan jaringan, manajemen risiko, dan konsep keamanan informasi.',
                'icon' => 'shield',
            ],
            [
                'title' => 'Linux Exploration',
                'description' => 'Belajar penggunaan Linux untuk administrasi sistem, networking, dan cybersecurity.',
                'icon' => 'terminal',
            ],
            [
                'title' => 'Python Programming',
                'description' => 'Mempelajari Python untuk otomasi sederhana, pemecahan masalah, dan pengembangan program.',
                'icon' => 'code',
            ],
            [
                'title' => 'Internet of Things (IoT)',
                'description' => 'Mempelajari mikrokontroler, sensor, dan integrasi perangkat pintar.',
                'icon' => 'chip',
            ],
            [
                'title' => 'Web Development',
                'description' => 'Mempelajari HTML, CSS, JavaScript, PHP, dan Laravel untuk membangun aplikasi web.',
                'icon' => 'web',
            ],
        ];
    }

    public function home(): View
    {
        return view('pages.home', [
            'profile' => $this->profile(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'profile' => $this->profile(),
            'interests' => $this->interests(),
            'timeline' => $this->timeline(),
        ]);
    }

    public function skills(): View
    {
        return view('pages.skills', [
            'profile' => $this->profile(),
            'skills' => $this->skillItems(),
        ]);
    }

    public function projects(): View
    {
        return view('pages.projects', [
            'profile' => $this->profile(),
            'projects' => $this->projectItems(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'profile' => $this->profile(),
        ]);
    }
}
