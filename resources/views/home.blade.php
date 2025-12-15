<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="PupukStore - Penyedia pupuk berkualitas untuk kebutuhan pertanian Anda" />
    <meta name="author" content="PupukStore Team" />
    <title>PupukStore - Solusi Pertanian Anda</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.ico') }}" />
    <!-- Font Awesome icons -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- Google fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
    <!-- Core theme CSS (includes Bootstrap) -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
</head>
<body id="page-top">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset('assets/img/pupukstore') }}" alt="PupukStore" /></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                Menu
                <i class="fas fa-bars ms-1"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                    
                    <li class="nav-item"><a class="nav-link" href="#portfolio">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#team">Tim</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
    <!-- Masthead -->
    <header class="masthead">
        <div class="container">
            <div class="masthead-subheading">Selamat Datang di PupukStore!</div>
            <div class="masthead-heading text-uppercase">Solusi Pertanian Anda</div>
            <a class="btn btn-primary btn-xl text-uppercase" href="#portfolio">Pelajari Lebih Lanjut</a>
        </div>
    </header>
    
    <!-- Portfolio Grid -->
    <section class="page-section bg-light" id="portfolio">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Produk</h2>
                <h3 class="section-subheading text-muted">Lihat koleksi pupuk berkualitas kami.</h3>
            </div>
            <div class="row">
                @forelse ($products as $product)
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal{{ $product->id }}">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i></div>
                                </div>
                                <img class="img-fluid img-thumbnail" src="{{ $product->image ? asset(str_replace('public/', '', $product->image)) : asset('assets/img/portfolio/placeholder.jpg') }}" alt="{{ $product->name }}" style="max-width: 100%; height: auto;" />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">{{ $product->name }}</div>
                                <div class="portfolio-caption-subheading text-muted">{{ $product->category }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Portfolio Modal -->
                    <div class="portfolio-modal modal fade" id="portfolioModal{{ $product->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="close-modal" data-bs-dismiss="modal"><img src="{{ asset('assets/img/close-icon.svg') }}" alt="Tutup modal" /></div>
                                <div class="container">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-8">
                                            <div class="modal-body">
                                                <h2 class="text-uppercase">{{ $product->name }}</h2>
                                                <p class="item-intro text-muted">{{ $product->category }}</p>
                                                <img class="img-fluid img-thumbnail" src="{{ $product->image ? asset(str_replace('public/', '', $product->image)) : asset('assets/img/portfolio/placeholder.jpg') }}" alt="{{ $product->name }}" style="max-width: 100%; height: auto;" />
                                                <p>{{ $product->description }}</p>
                                                <ul class="list-inline">
                                                    <li><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</li>
                                                </ul>
                                                <button class="btn btn-primary btn-xl text-uppercase" data-bs-dismiss="modal" type="button">
                                                    <i class="fas fa-xmark me-1"></i>
                                                    Tutup
                                                </button>
                                                <button>  <a href="https://wa.me/6287833955798" class="btn btn-success">
                                        
                                        WhatsApp
                                    </a>
                                                    </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Tidak ada produk yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- About -->
    <section class="page-section" id="about">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Tentang Kami</h2>
                <h3 class="section-subheading text-muted">Kami berkomitmen untuk mendukung pertanian Anda.</h3>
            </div>
            <ul class="timeline">
                <li>
                    <div class="timeline-image"><img class="rounded-circle img-fluid" src="{{ asset('assets/img/about/gambar1.png') }}" alt="..." /></div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4>2009-2011</h4>
                            <h4 class="subheading">Awal Mula Kami</h4>
                        </div>
                        <div class="timeline-body"><p class="text-muted">Kami memulai perjalanan sebagai penyedia pupuk lokal untuk petani kecil.</p></div>
                    </div>
                </li>
                <li class="timeline-inverted">
                    <div class="timeline-image"><img class="rounded-circle img-fluid" src="{{ asset('assets/img/about/gambar2.png') }}" alt="..." /></div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4>Maret 2011</h4>
                            <h4 class="subheading">PupukStore Lahir</h4>
                        </div>
                        <div class="timeline-body"><p class="text-muted">PupukStore resmi didirikan sebagai platform distribusi pupuk.</p></div>
                    </div>
                </li>
                <li>
                    <div class="timeline-image"><img class="rounded-circle img-fluid" src="{{ asset('assets/img/about/gambar3.png') }}" alt="..." /></div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4>Desember 2015</h4>
                            <h4 class="subheading">Layanan Penuh</h4>
                        </div>
                        <div class="timeline-body"><p class="text-muted">Kami memperluas layanan ke e-commerce dan konsultasi pertanian.</p></div>
                    </div>
                </li>
                <li class="timeline-inverted">
                    <div class="timeline-image"><img class="rounded-circle img-fluid" src="{{ asset('assets/img/about/gambar4.png') }}" alt="..." /></div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4>Juli 2020</h4>
                            <h4 class="subheading">Ekspansi Fase Dua</h4>
                        </div>
                        <div class="timeline-body"><p class="text-muted">Menjangkau pasar nasional dengan teknologi modern.</p></div>
                    </div>
                </li>
                <li class="timeline-inverted">
                    <div class="timeline-image">
                        <h4>
                            Jadilah Bagian
                            <br />
                            dari
                            <br />
                            Cerita Kami!
                        </h4>
                    </div>
                </li>
            </ul>
        </div>
    </section>
    <!-- Team -->
    <section class="page-section bg-light" id="team">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Tim Kami</h2>
                <h3 class="section-subheading text-muted">Kenali tim di balik PupukStore.</h3>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="team-member">
                        <img class="mx-auto rounded-circle" src="{{ asset('assets/img/team/owner.jpg') }}" alt="..." />
                         <h4>ALIF WILDAN FAUZUR.R</h4>
                            <p class="text-muted">Owner</p>
                            <a class="btn btn-dark btn-social mx-2" href="https://www.instagram.com/alif_wildan/" aria-label="Parveen Anand Twitter Profile"><i class="fab fa-instagram"></i></a>
                            <a class="btn btn-dark btn-social mx-2" href="https://www.facebook.com/wildan.soekamti.1?locale=id_ID" aria-label="Parveen Anand Facebook Profile"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-dark btn-social mx-2" href="https://wa.me/6287833955798" aria-label="Parveen Anand LinkedIn Profile"><i class="fab fa-whatsapp"></i></a>
                            <a class="btn btn-dark btn-social mx-2" href="https://www.youtube.com/@BerkahUkirJepara" aria-label="Parveen Anand LinkedIn Profile"><i class="fab fa-youtube"></i></a>
                       </div>
                </div>
                <div class="col-lg-4">
                    <div class="team-member">
                        <img class="mx-auto rounded-circle" src="{{ asset('assets/img/team/ipin.jpg') }}" alt="..." />
                        <h4>MUHAMMAD ALFIN ALAUDIN</h4>
                            <p class="text-muted">Desainer Website</p>
                            <a class="btn btn-dark btn-social mx-2" href="https://www.instagram.com/petruk_breedt/?next=%2F" aria-label="Diana Petersen Twitter Profile"><i class="fab fa-instagram"></i></a>
                            <a class="btn btn-dark btn-social mx-2" href="https://www.facebook.com/petruk.keciel.5" aria-label="Diana Petersen Facebook Profile"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-dark btn-social mx-2" href="https://wa.me/628818614122" aria-label="Diana Petersen LinkedIn Profile"><i class="fab fa-whatsapp"></i></a>
                     </div>
                </div>
                <div class="col-lg-4">
                    <div class="team-member">
                        <img class="mx-auto rounded-circle" src="{{ asset('assets/img/team/WAKET.jpg') }}" alt="..." />
                        <h4>WAKET</h4>
                            <p class="text-muted">Karyawan Toko</p>
                            <a class="btn btn-dark btn-social mx-2" href="https://www.instagram.com/waket_123/" aria-label="Larry Parker Twitter Profile"><i class="fab fa-instagram"></i></a>
                            <a class="btn btn-dark btn-social mx-2" href="https://www.facebook.com/waketburona.pakkaji.1?locale=id_ID"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-dark btn-social mx-2" href="https://wa.me/62081513792864" aria-label="Larry Parker LinkedIn Profile"><i class="fab fa-whatsapp"></i></a>
                         </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 mx-auto text-center"><p class="large text-muted">Kami adalah tim yang berdedikasi untuk memberikan solusi pertanian terbaik melalui PupukStore.</p></div>
            </div>
        </div>
    </section>
    <!-- Contact -->
    <section class="page-section" id="contact">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Kontak Kami</h2>
                <h3 class="section-subheading text-muted">Hubungi kami untuk informasi lebih lanjut.</h3>
            </div>
            <form id="contactForm" action="{{ route('contact.submit') }}" method="POST" data-sb-form-api-token="API_TOKEN">
                @csrf
                <div class="row align-items-stretch mb-5">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control" id="name" name="name" type="text" placeholder="Nama Anda *" data-sb-validations="required" />
                            <div class="invalid-feedback" data-sb-feedback="name:required">Nama wajib diisi.</div>
                        </div>
                        <div class="form-group">
                            <input class="form-control" id="email" name="email" type="email" placeholder="Email Anda *" data-sb-validations="required,email" />
                            <div class="invalid-feedback" data-sb-feedback="email:required">Email wajib diisi.</div>
                            <div class="invalid-feedback" data-sb-feedback="email:email">Email tidak valid.</div>
                        </div>
                        <div class="form-group mb-md-0">
                            <input class="form-control" id="phone" name="phone" type="tel" placeholder="Nomor Telepon Anda *" data-sb-validations="required" />
                            <div class="invalid-feedback" data-sb-feedback="phone:required">Nomor telepon wajib diisi.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group form-group-textarea mb-md-0">
                            <textarea class="form-control" id="message" name="message" placeholder="Pesan Anda *" data-sb-validations="required"></textarea>
                            <div class="invalid-feedback" data-sb-feedback="message:required">Pesan wajib diisi.</div>
                        </div>
                    </div>
                </div>
                <div class="d-none" id="submitSuccessMessage">
                    <div class="text-center text-white mb-3">
                        <div class="fw-bolder">Pengiriman formulir berhasil!</div>
                        Terima kasih telah menghubungi kami.
                    </div>
                </div>
                <div class="d-none" id="submitErrorMessage"><div class="text-center text-danger mb-3">Error mengirim pesan!</div></div>
                <div class="text-center"><button class="btn btn-primary btn-xl text-uppercase" id="submitButton" type="submit">Kirim Pesan</button></div>
            </form>
        </div>
    </section>
    <!-- Footer -->
    <footer class="footer py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 text-lg-start">Hak Cipta © PupukStore 2025</div>
                <div class="col-lg-4 my-3 my-lg-0">
                    <a class="btn btn-dark btn-social mx-2" href="#!" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-dark btn-social mx-2" href="#!" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-dark btn-social mx-2" href="#!" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="link-dark text-decoration-none me-3" href="#!">Kebijakan Privasi</a>
                    <a class="link-dark text-decoration-none" href="#!">Syarat Penggunaan</a>
                </div>
            </div>
        </div>
    </footer>
    <!-- Bootstrap core JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS -->
    <script src="{{ asset('js/scripts.js') }}"></script>
    <!-- SB Forms JS (opsional, hapus jika tidak digunakan) -->
    <!-- <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script> -->
</body>
</html>