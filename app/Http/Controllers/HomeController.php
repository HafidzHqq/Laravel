<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $judul1 = 'Peran Keaktifan Mahasiswa dalam Organisasi Kemahasiswaan terhadap Pengembangan Soft Skills';

        $ISI1 = 'Keaktifan mahasiswa dalam organisasi kemahasiswaan memiliki peran penting dalam menunjang pengembangan soft skills yang tidak selalu diperoleh secara optimal di ruang kelas. Organisasi kemahasiswaan menjadi wadah pembelajaran non-formal yang melatih mahasiswa untuk berinteraksi, bekerja sama, dan menghadapi berbagai dinamika sosial.
            Melalui keterlibatan aktif dalam organisasi, mahasiswa belajar mengembangkan keterampilan komunikasi, baik secara lisan maupun tulisan. Kegiatan seperti rapat, diskusi, penyusunan proposal, serta penyampaian aspirasi melatih mahasiswa untuk menyampaikan gagasan secara sistematis dan persuasif. Hal ini sangat penting sebagai bekal di dunia kerja yang menuntut kemampuan komunikasi efektif.
            Selain komunikasi, keaktifan berorganisasi juga berkontribusi terhadap pembentukan jiwa kepemimpinan. Mahasiswa yang terlibat sebagai pengurus atau koordinator kegiatan dilatih untuk mengambil keputusan, mengelola konflik, serta bertanggung jawab atas tugas yang diemban. Pengalaman ini membentuk sikap kepemimpinan yang adaptif dan berorientasi pada solusi.
            Dengan demikian, organisasi kemahasiswaan berfungsi sebagai sarana strategis dalam membangun karakter dan soft skills mahasiswa. Oleh karena itu, perguruan tinggi perlu mendorong partisipasi aktif mahasiswa dalam organisasi sebagai bagian dari upaya mencetak lulusan yang kompeten dan berdaya saing.';
        
        $judul2 = 'Pentingnya Keterampilan Komunikasi bagi Mahasiswa di Era Globalisasi';
        $ISI2 = 'Di era globalisasi dan digitalisasi saat ini, keterampilan komunikasi menjadi salah satu kompetensi utama yang harus dimiliki oleh mahasiswa. Tidak hanya dalam konteks akademik, kemampuan komunikasi juga berperan penting dalam dunia kerja, organisasi, dan kehidupan sosial.
    Mahasiswa dituntut untuk mampu menyampaikan ide, berdiskusi secara kritis, serta berkolaborasi dengan individu dari latar belakang yang beragam. Keterampilan komunikasi yang baik membantu mahasiswa membangun relasi, menyelesaikan masalah, dan meningkatkan kepercayaan diri dalam berbagai situasi. 
    Salah satu cara efektif untuk meningkatkan keterampilan komunikasi adalah melalui keterlibatan aktif dalam kegiatan organisasi, seminar, dan diskusi publik. Aktivitas tersebut memberikan ruang bagi mahasiswa untuk berlatih berbicara di depan umum, menyampaikan pendapat, serta menerima kritik secara konstruktif.
    Selain itu, perkembangan teknologi menuntut mahasiswa untuk menguasai komunikasi digital, seperti penulisan email profesional, presentasi daring, dan komunikasi melalui media sosial secara etis. Oleh karena itu, pengembangan keterampilan komunikasi perlu dilakukan secara berkelanjutan dan terintegrasi dalam proses pendidikan tinggi. 
    Kesimpulannya, keterampilan komunikasi merupakan modal penting bagi mahasiswa untuk menghadapi tantangan global. Mahasiswa yang memiliki kemampuan komunikasi yang baik akan lebih siap bersaing dan beradaptasi di dunia profesional.';

        $judul3 = 'lorem dolor sit amet consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua  ';
        $ISI3 = 'ips   um dolor sit amet consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua Ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur Excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum                        ';
            return view('home', [
                'title' => 'Welcome to my page!',
                'judul1' => $judul1,
                'ISI1' => $ISI1,
                'judul2' => $judul2,
                'ISI2' => $ISI2,
                'judul3' => $judul3,
                'ISI3' => $ISI3,
            ]);
    }
}


