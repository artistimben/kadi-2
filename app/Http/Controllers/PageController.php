<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'title' => 'Kadıoğlu Dijital Group | Yeni Nesil Dijital Ekosistem',
            'meta_description' => 'Medya, teknoloji, yazılım, siber güvenlik, eğitim ve dijital platform alanlarında faaliyet gösteren markaları tek bir stratejik yapı altında birleştiren dijital grup.'
        ]);
    }

    public function media()
    {
        return view('sectors.media', [
            'title' => 'Media & Experience (Dioreal) | Kadıoğlu Dijital Group',
            'meta_description' => 'Sosyal medya yönetimi, influencer marketing, profesyonel prodüksiyon ve Dioreal markasıyla dijital deneyim tasarımı.'
        ]);
    }

    public function tech()
    {
        return view('sectors.tech', [
            'title' => 'Technology & Software (X / Y) | Kadıoğlu Dijital Group',
            'meta_description' => 'Web yazılım, kurumsal otomasyon, POS/QR menü, CRM, SaaS çözümleri, mobil uygulama ve entegrasyonlar.'
        ]);
    }

    public function cyber()
    {
        return view('sectors.cyber', [
            'title' => 'Cyber Security & IT (Xy) | Kadıoğlu Dijital Group',
            'meta_description' => 'Siber güvenlik danışmanlığı, penetrasyon testleri, sunucu yönetimi, network ve yüksek kullanılabilirlik çözümleri.'
        ]);
    }

    public function education()
    {
        return view('sectors.education', [
            'title' => 'Education Platform (Nexera Academy) | Kadıoğlu Dijital Group',
            'meta_description' => 'Online eğitim platformları, sertifikasyon programları, yapay zeka, medya ve teknoloji eğitimleri.'
        ]);
    }

    public function community()
    {
        return view('sectors.community', [
            'title' => 'Community & Digital Platforms (Silvermind) | Kadıoğlu Dijital Group',
            'meta_description' => 'Dijital topluluk platformları, sosyal fayda projeleri, forum ve üyelik sistemleri, emekli kamu platformları.'
        ]);
    }

    public function about()
    {
        return view('about', [
            'title' => 'Hakkımızda | Kadıoğlu Dijital Group',
            'meta_description' => 'Kadıoğlu Dijital Group\'un kuruluş hikayesi, kurumsal vizyonu, yönetim felsefesi ve geleceğe yönelik dijital hedefleri.'
        ]);
    }

    public function ecosystem()
    {
        return view('ecosystem', [
            'title' => 'Dijital Ekosistem ve Sinerji Flow | Kadıoğlu Dijital Group',
            'meta_description' => 'Medya, yazılım, siber güvenlik, eğitim ve topluluk platformlarının birbirini nasıl beslediğini gösteren entegrasyon modeli.'
        ]);
    }

    public function contact()
    {
        return view('contact', [
            'title' => 'İletişim & Sıkça Sorulan Sorular | Kadıoğlu Dijital Group',
            'meta_description' => 'Kadıoğlu Dijital Group ile bağlantıya geçin. Genel merkez adresimiz, telefonlarımız, e-posta adreslerimiz ve SSS.'
        ]);
    }

    public function careers()
    {
        return view('careers', [
            'title' => 'Kariyer & Çalışma Kültürü | Kadıoğlu Dijital Group',
            'meta_description' => 'Geleceğin teknolojilerini üreten ekiplerimize katılın. Açık pozisyonlar, çalışma kültürümüz ve sunduğumuz imkanlar.'
        ]);
    }
}

