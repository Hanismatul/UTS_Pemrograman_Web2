<?php

namespace App\Controllers;

class Artikel extends BaseController
{
    private function dataArtikel(): array
    {
        return [
            'apa-itu-codeigniter' => [
                'judul' => 'Belajar PBO dengan PHP: Class, Object, Constructor, dan Enkapsulasi',
                'tgl'   => '23 September 2026',
                'isi'   => 'Mengenal Pemrograman Berorientasi Objek (PBO) dengan PHP

1. Pengertian Pemrograman Berorientasi Objek (PBO)
Pemrograman Berorientasi Objek atau yang dikenal dengan istilah *Object Oriented Programming* (OOP) merupakan metode pemrograman yang menggunakan objek sebagai dasar dalam menyusun sebuah program. Dalam konsep ini, program dibuat dengan menggabungkan data dan fungsi ke dalam suatu kesatuan yang disebut objek. PHP merupakan salah satu bahasa pemrograman yang mendukung konsep PBO. Dengan menggunakan PBO, kode program dapat disusun menjadi lebih terstruktur, mudah dipahami, mudah dikembangkan, dan dapat digunakan kembali. PBO sangat bermanfaat dalam pengembangan website, terutama ketika aplikasi memiliki banyak fitur dan membutuhkan pengelolaan kode yang lebih rapi.

2. Konsep Dasar PBO dalam PHP
Terdapat beberapa konsep utama dalam Pemrograman Berorientasi Objek menggunakan PHP, yaitu:
A. Class (Kelas)
Class merupakan cetakan atau rancangan yang digunakan untuk membuat objek. Class berisi properti dan method yang akan dimiliki oleh objek.
Contoh kode:

```php
<?php
class Mahasiswa {
    public $nama;
    public $nim;
}
?>
```
B. Object (Objek)
Object merupakan hasil atau bentuk nyata dari sebuah class. Objek dibuat berdasarkan rancangan yang telah ditentukan di dalam class.
Contoh kode:

```php
<?php
class Mahasiswa {
    public $nama;
}

$mhs = new Mahasiswa();
$mhs->nama = "Hanismatul";

echo $mhs->nama;
?>
```
C. Property (Properti)
Property merupakan variabel yang berada di dalam class dan digunakan untuk menyimpan data atau karakteristik suatu objek. Contohnya adalah nama, NIM, alamat, dan program studi mahasiswa.

D. Method (Metode)
Method merupakan fungsi yang berada di dalam class dan digunakan untuk menjalankan suatu tindakan atau proses. Contohnya adalah method untuk menampilkan data mahasiswa, menghitung nilai, atau mengubah informasi.

3. Constructor dalam PHP
Constructor merupakan method khusus yang secara otomatis dijalankan ketika sebuah objek dibuat menggunakan perintah `new`. Dalam PHP, constructor ditulis menggunakan nama `__construct()`. Constructor biasanya digunakan untuk memberikan nilai awal pada properti objek.
Contoh kode:

```php
<?php
class Mahasiswa {
    public $nama;
    public $prodi;

    public function __construct($nama, $prodi) {
        $this->nama = $nama;
        $this->prodi = $prodi;
    }

    public function tampilkanData() {
        echo "Nama: " . $this->nama . "<br>";
        echo "Prodi: " . $this->prodi;
    }
}

$mhs = new Mahasiswa("Andi", "Sistem Informasi");
$mhs->tampilkanData();
?>
```
Dengan adanya constructor, pengisian data awal objek menjadi lebih praktis dan terstruktur.

4. Encapsulation (Enkapsulasi)
Enkapsulasi merupakan konsep PBO yang digunakan untuk melindungi data di dalam sebuah class agar tidak dapat diakses atau diubah secara langsung dari luar class. Dalam PHP, enkapsulasi menggunakan tiga jenis hak akses (*access modifier*), yaitu:
- Public:Properti atau method dapat diakses dari luar maupun dalam class.
- Private: Properti atau method hanya dapat diakses dari dalam class itu sendiri.
- Protected: Properti atau method dapat diakses dari class itu sendiri dan class turunannya.
Contoh kode:

```php
<?php
class Mahasiswa {
    private $nama;

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }
}

$mhs = new Mahasiswa();
$mhs->setNama("Hanismatul");

echo $mhs->getNama();
?>
```
Pada contoh tersebut, properti `$nama` menggunakan akses private sehingga tidak dapat diakses secara langsung dari luar class. Untuk mengaksesnya, digunakan method `setNama()` dan `getNama()`.

5. Keuntungan Menggunakan PBO dengan PHP
Beberapa keuntungan menggunakan Pemrograman Berorientasi Objek dalam PHP adalah:
1. Kode lebih terstruktur: Program disusun berdasarkan class dan objek sehingga lebih mudah dipahami.
2. Mudah digunakan kembali: Class dapat digunakan kembali untuk membuat objek lain.
3. Keamanan data: Enkapsulasi membantu melindungi data dari akses langsung.
4. Mudah dikembangkan: Penambahan fitur dapat dilakukan dengan lebih terorganisasi.
5. Mempermudah pemeliharaan: Kesalahan program lebih mudah ditemukan dan diperbaiki.

6. Penerapan PBO dalam Pengembangan Website
PBO dengan PHP dapat diterapkan dalam berbagai jenis website, seperti website sekolah, sistem informasi mahasiswa, toko online, sistem perpustakaan, dan aplikasi pengelolaan data. Sebagai contoh, dalam website sistem informasi mahasiswa, dapat dibuat class Mahasiswa yang memiliki properti nama, NIM, dan program studi. Kemudian, class tersebut dapat memiliki method untuk menampilkan, menambahkan, dan mengelola data mahasiswa. Dengan penerapan PBO, pengembangan website menjadi lebih terorganisasi dan mempermudah programmer dalam mengelola aplikasi.

Kesimpulan
Pemrograman Berorientasi Objek (PBO) dengan PHP merupakan pendekatan pemrograman yang membantu programmer dalam membuat aplikasi secara terstruktur dan sistematis. Konsep seperti class, object, property, method, constructor, dan enkapsulasi menjadi dasar penting dalam memahami PBO. Dengan mempelajari PBO, programmer dapat mengembangkan website yang lebih mudah dikelola, dikembangkan, dan dipelihara. Oleh karena itu, memahami PBO merupakan salah satu kemampuan penting bagi seseorang yang ingin mendalami pemrograman web menggunakan PHP.',

            ],
            'routing-di-ci4' => [
                'judul' => 'Constructor PHP: Pengertian, Fungsi, Cara Kerja, dan Contoh Program.',
                'tgl'   => '30 September 2026',
                'isi'   => 'Mengenal Constructor dalam Pemrograman PHP

1. Pengertian Constructor
Constructor merupakan salah satu konsep penting dalam Pemrograman Berorientasi Objek (PBO) atau *Object Oriented Programming* (OOP). Constructor adalah method khusus yang secara otomatis dijalankan ketika sebuah objek dibuat dari suatu class. Dalam bahasa pemrograman PHP, constructor ditulis menggunakan nama `__construct()`. Constructor berfungsi untuk memberikan nilai awal atau melakukan proses inisialisasi terhadap properti yang terdapat di dalam class. Dengan menggunakan constructor, programmer tidak perlu mengisi nilai setiap properti secara terpisah setelah objek dibuat. Hal ini membuat kode program menjadi lebih praktis, rapi, dan mudah dikelola.

2. Fungsi Constructor dalam PHP
Constructor memiliki beberapa fungsi penting dalam pengembangan program, antara lain:
1. Memberikan nilai awal: Mengisi properti objek dengan data awal ketika objek dibuat.
2. Mempermudah pembuatan objek: Data dapat langsung diberikan melalui parameter constructor.
3. Menginisialisasi objek: Menyiapkan kondisi awal objek agar siap digunakan.
4. Membuat kode lebih terstruktur: Proses pengaturan nilai awal ditempatkan dalam satu method khusus.
5. Mengurangi penulisan kode berulang: Programmer tidak perlu mengatur properti satu per satu setiap kali objek dibuat.

3. Contoh Constructor dalam PHP
Berikut contoh sederhana penggunaan constructor pada class Mahasiswa:

```php
<?php

class Mahasiswa {
    public $nama;
    public $prodi;

    public function __construct($nama, $prodi) {
        $this->nama = $nama;
        $this->prodi = $prodi;
    }

    public function tampilkanData() {
        echo "Nama: " . $this->nama . "<br>";
        echo "Program Studi: " . $this->prodi;
    }
}

$mahasiswa = new Mahasiswa("Hanismatul", "Sistem Informasi");

$mahasiswa->tampilkanData();

?>
```
Hasil output:
Nama: Hanismatul
Program Studi: Sistem Informasi
Pada contoh tersebut, constructor `__construct()` akan otomatis dijalankan ketika objek `$mahasiswa` dibuat. Nilai nama dan program studi langsung dimasukkan ke dalam properti class melalui parameter constructor.

4. Cara Kerja Constructor
Cara kerja constructor dalam PHP dapat dijelaskan melalui beberapa tahapan:
1. Programmer membuat sebuah class.
2. Di dalam class terdapat method `__construct()`.
3. Programmer membuat objek menggunakan perintah `new`.
4. Constructor dijalankan secara otomatis.
5. Nilai yang diberikan melalui parameter dimasukkan ke dalam properti objek.
6. Objek siap digunakan untuk menjalankan method lainnya.

5. Perbedaan Constructor dan Method Biasa
Constructor dan method biasa sama-sama merupakan fungsi yang berada di dalam class. Namun, keduanya memiliki perbedaan.
| Constructor | Method Biasa |
|---|---|
| Menggunakan nama `__construct()` | Menggunakan nama sesuai kebutuhan |
| Dipanggil otomatis saat objek dibuat | Dipanggil secara manual |
| Umumnya digunakan untuk inisialisasi objek | Digunakan untuk menjalankan suatu tindakan |
| Dapat menerima parameter | Dapat menerima parameter |

6. Keuntungan Menggunakan Constructor
Penggunaan constructor memberikan beberapa keuntungan dalam pemrograman PHP, yaitu:
- Membuat proses pembuatan objek lebih mudah.
- Mempermudah pengaturan nilai awal properti.
- Menghasilkan kode yang lebih singkat dan terstruktur.
- Mengurangi kesalahan dalam proses inisialisasi objek.
- Mendukung penerapan konsep Pemrograman Berorientasi Objek.

7. Penerapan Constructor dalam Pengembangan Website
Constructor dapat diterapkan dalam berbagai pengembangan website, seperti sistem informasi mahasiswa, website sekolah, toko online, sistem perpustakaan, dan aplikasi pengelolaan data. Sebagai contoh, dalam sistem informasi mahasiswa, constructor dapat digunakan untuk memberikan nilai awal berupa NIM, nama, dan program studi ketika data mahasiswa dibuat. Dengan demikian, setiap objek mahasiswa dapat memiliki data awal yang sesuai dengan informasi yang diberikan oleh pengguna.

8. Kesimpulan
Constructor merupakan method khusus dalam PHP yang berfungsi untuk menginisialisasi objek dan memberikan nilai awal pada properti suatu class. Constructor menggunakan nama `__construct()` dan dijalankan secara otomatis ketika objek dibuat. Dengan memahami dan menerapkan constructor, programmer dapat membuat kode program yang lebih sederhana, terstruktur, efisien, dan mudah dikembangkan. Oleh karena itu, constructor menjadi salah satu materi penting yang perlu dipahami dalam mempelajari Pemrograman Berorientasi Objek menggunakan PHP.',

            ],
            'layout-dan-view' => [
                'judul' => 'Enkapsulasi PHP: Pengertian, Tujuan, Access Modifier, dan Contoh Program.',
                'tgl'   => '14 Oktober 2026',
                'isi'   => 'Mengenal Enkapsulasi (Encapsulation) dalam Pemrograman PHP

1. Pengertian Enkapsulasi
Enkapsulasi atau *Encapsulation* merupakan salah satu konsep dasar dalam Pemrograman Berorientasi Objek (PBO) atau *Object Oriented Programming* (OOP). Enkapsulasi adalah teknik untuk membungkus data dan method ke dalam sebuah class serta membatasi akses langsung terhadap data tersebut dari luar class. Dalam bahasa pemrograman PHP, enkapsulasi digunakan untuk melindungi properti agar tidak dapat diubah atau diakses secara sembarangan. Dengan adanya enkapsulasi, programmer dapat mengatur bagaimana data dibaca, diubah, dan digunakan melalui method tertentu. Enkapsulasi sangat penting dalam pengembangan aplikasi karena membantu menjaga keamanan dan konsistensi data serta membuat kode program lebih terstruktur.

2. Tujuan Enkapsulasi dalam PHP
Enkapsulasi memiliki beberapa tujuan utama, yaitu:
1. Melindungi data: Mencegah properti diakses atau diubah secara langsung dari luar class.
2. Mengontrol akses: Mengatur bagian program yang boleh membaca atau mengubah suatu data.
3. Menjaga konsistensi data: Memastikan perubahan data dilakukan melalui proses yang telah ditentukan.
4. Mempermudah pemeliharaan program: Membuat kode lebih terorganisasi dan mudah diperbaiki.
5. Meningkatkan keamanan program: Mengurangi risiko perubahan data yang tidak sesuai dengan aturan aplikasi.

3. Access Modifier dalam Enkapsulasi PHP
Dalam PHP, enkapsulasi menggunakan tiga jenis access modifier atau hak akses, yaitu:
A. Public
Public merupakan hak akses yang memungkinkan properti dan method digunakan dari dalam maupun luar class.
Contoh:

```php
<?php
class Mahasiswa {
    public $nama = "Hanismatul";
}

$mhs = new Mahasiswa();
echo $mhs->nama;
?>
```
Hasil output:
Hanismatul

B. Private
Private merupakan hak akses yang membatasi properti dan method agar hanya dapat digunakan dari dalam class tempat properti atau method tersebut dideklarasikan.
Contoh:

```php
<?php
class Mahasiswa {
    private $nama = "Hanismatul";

    public function tampilkanNama() {
        return $this->nama;
    }
}

$mhs = new Mahasiswa();
echo $mhs->tampilkanNama();
?>
```
Hasil output:
Hanismatul
Pada contoh tersebut, properti `$nama` bersifat private sehingga hanya dapat diakses melalui method yang tersedia di dalam class.

C. Protected
Protected merupakan hak akses yang memungkinkan properti dan method digunakan di dalam class itu sendiri serta class turunannya (*child class*).
Contoh:

```php
<?php
class Orang {
    protected $nama = "Hanismatul";
}

class Mahasiswa extends Orang {
    public function tampilkanNama() {
        return $this->nama;
    }
}

$mhs = new Mahasiswa();
echo $mhs->tampilkanNama();
?>
```
Hasil output:
Hanismatul
Pada contoh tersebut, class Mahasiswa dapat mengakses properti `$nama` karena merupakan turunan dari class Orang.

4. Contoh Penerapan Enkapsulasi dalam PHP
Berikut contoh penerapan enkapsulasi menggunakan method setter dan getter:

```php
<?php

class Mahasiswa {
    private $nama;
    private $nim;

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function setNim($nim) {
        $this->nim = $nim;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getNim() {
        return $this->nim;
    }
}

$mhs = new Mahasiswa();

$mhs->setNama("Hanismatul");
$mhs->setNim("22446688");

echo "Nama: " . $mhs->getNama() . "<br>";
echo "NIM: " . $mhs->getNim();

?>
```

Hasil output:
Nama: Hanismatul
NIM: 22446688
Dalam contoh tersebut, properti nama dan NIM menggunakan akses private. Untuk mengisi data digunakan method setter, sedangkan untuk menampilkan data digunakan method getter.

5. Perbedaan Public, Private, dan Protected
| Jenis akses | Dalam class | Class turunan | Dari luar class |
|---|---|---|---|
| Public | Bisa | Bisa | Bisa |
| Private | Bisa | Tidak bisa secara langsung | Tidak bisa |
| Protected | Bisa | Bisa | Tidak bisa |

6. Manfaat Enkapsulasi dalam Pengembangan Website
Enkapsulasi dapat diterapkan dalam berbagai jenis aplikasi website, seperti:
- Sistem informasi mahasiswa: Melindungi data NIM, nama, dan nilai mahasiswa.
- Website perpustakaan: Mengatur akses terhadap data buku dan anggota.
- Toko online: Mengontrol perubahan harga dan stok produk.
- Sistem login: Mengelola informasi pengguna melalui proses yang telah ditentukan.
- Sistem keuangan: Membatasi perubahan data saldo melalui method tertentu.
Dengan menerapkan enkapsulasi, pengelolaan data dalam website menjadi lebih terkontrol dan terstruktur.

7. Kesimpulan
Enkapsulasi merupakan salah satu konsep penting dalam Pemrograman Berorientasi Objek menggunakan PHP. Konsep ini berfungsi untuk membungkus data dan method dalam sebuah class serta mengatur hak akses terhadap properti dan method tersebut. PHP menyediakan tiga jenis access modifier, yaitu public, private, dan protected. Selain itu, penggunaan method setter dan getter membantu programmer mengontrol proses pengisian dan pengambilan data. Dengan memahami enkapsulasi, programmer dapat membuat aplikasi website yang lebih terstruktur, mudah dikembangkan, dan memiliki pengelolaan data yang lebih baik.',
            ],
        ];
    }

    public function index()
    {
        return view('pages/artikel', [
            'title'   => 'Artikel',
            'artikel' => $this->dataArtikel(),
        ]);
    }

    public function detail($slug)
    {
        $semua = $this->dataArtikel();

        if (! isset($semua[$slug])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('pages/artikel_detail', [
            'title'   => $semua[$slug]['judul'],
            'artikel' => $semua[$slug],
        ]);
    }
}
