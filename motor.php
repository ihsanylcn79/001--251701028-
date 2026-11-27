<251701028>_motor.php 
<?php
// SENİN YAZACAĞIN TEK DOSYA.
// Kara kutudaki kantinle BİREBİR aynı çalışan motoru yaz.
// $s : oyunun şu anki durumu (anahtarlar ortak.php içindeki baslangic() ile aynı kalmalı)
// $a : hamle →  'M' (müşteri)  |  'G' (günü kapat)  |  'T-urun-adet' (ör. 'T-tost-5')
// Dönüş: hamleden sonraki yeni durum.
// Müşteriyi almak için: musteri($s['no'], $sira)   Olay için: olay($s['no'], $sira)
// Kullanabileceğin: $x = $s['no'] % 10;  $y = intdiv($s['no'], 10) % 10;
declare(strict_types=1);
function adim(array $s, string $a): array {
    // Şimdilik hiçbir şey yapmıyor. Kara kutuyu gözlemle, kuralları bul, buraya yaz.
M,T-kahve-1,M,M,T-kahve-1,M,M,G,M,T-ayran-1,M,M,T-ayran-1,M,T-cay-1,M,T-cay-1,G,M,T-su-1,M,M,M,T-su-1,M,T-
cay-2,G,M,T-su-1,M,T-tost-1,M,M,M,G,M,T-cay-1,M,T-kahve-1,M,T-hamburger-1,M,T-su-1,M,G
    return $s;
}
