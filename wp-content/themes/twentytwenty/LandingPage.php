<?php
/**
 * Template Name: LandingTemplate
 * Template Post Type: post, page
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
?>

<body>

    <div id="mainNotification" class="alert alert-dark shadow-lg d-none fade show" role="alert">
        <strong class="text-warning">Notifikasi:</strong> <span id="notificationMessage">Pesan disini</span>
    </div>

    <header class="hero-section">
        <div class="container">
            <h4 class="font-serif text-white mb-3"
                style="letter-spacing: 3px; font-size: 1.1rem; text-transform: uppercase;">Signature Collection</h4>
            <h1 class="hero-title">Kopi Arabica Premium</h1>
            <p class="hero-subtitle">Dipanen dari dataran tinggi pilihan, dipanggang dengan kesempurnaan. Rasakan
                simfoni rasa dalam setiap sesapan. Eksklusif untuk Anda.</p>

            <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#orderModal">
                Pesan Eksklusif
            </button>
        </div>
    </header>

    <div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header px-4 py-3">
                    <h5 class="modal-title font-serif fs-4" id="orderModalLabel">Detail Pemesanan</h5>
                    <button type="button" class="btn-close-custom" data-bs-dismiss="modal"
                        aria-label="Close">&times;</button>
                </div>

                <div class="modal-body p-4">
                    <form id="orderForm">
                        <div class="mb-4">
                            <label for="nama_pemesan" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama_pemesan" class="form-control" placeholder="Tuliskan nama Anda"
                                required>
                        </div>

                        <div class="mb-4">
                            <label for="nomor_wa" class="form-label">Nomor WhatsApp</label>
                            <input type="tel" id="nomor_wa" class="form-control" placeholder="Contoh: 081234567890"
                                required>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label">Alamat Surel (Email)</label>
                            <input type="email" id="email" class="form-control" placeholder="email@domain.com" required>
                        </div>

                        <div class="row">
                            <div class="col-md-8 mb-4">
                                <label for="nama_produk" class="form-label">Produk</label>
                                <input type="text" id="nama_produk" class="form-control"
                                    style="background: rgba(0,0,0,0.2);" value="Kopi Arabica Premium" readonly>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label for="jumlah" class="form-label">Kuantitas</label>
                                <input type="number" id="jumlah" class="form-control" value="1" min="1" required>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-gold w-100" id="btnSubmit">
                                Selesaikan Pemesanan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById('orderForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const btnSubmit = document.getElementById('btnSubmit');
            const form = this;
            const mainNotification = document.getElementById('mainNotification');
            const notificationMessage = document.getElementById('notificationMessage');

            // UI Loading State
            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memverifikasi...';
            btnSubmit.disabled = true;

            const data = {
                nama_pemesan: document.getElementById('nama_pemesan').value,
                nomor_wa: document.getElementById('nomor_wa').value,
                email: document.getElementById('email').value,
                nama_produk: document.getElementById('nama_produk').value,
                jumlah: document.getElementById('jumlah').value,
            };

            axios.post('http://localhost:8001/api/orders', data)
                .then(function (response) {

                    var modalElement = document.getElementById('orderModal');
                    var modalInstance = bootstrap.Modal.getInstance(modalElement);
                    modalInstance.hide();

                    mainNotification.classList.remove('d-none');
                    mainNotification.classList.replace('alert-dark', 'alert-success');
                    notificationMessage.innerHTML = 'Pesanan Anda telah kami terima secara eksklusif. Kami akan segera menghubungi Anda.';

                    form.reset();
                    document.getElementById('nama_produk').value = "Kopi Arabica Premium";

                    setTimeout(() => {
                        mainNotification.classList.add('d-none');
                    }, 5000);
                })
                .catch(function (error) {
                    mainNotification.classList.remove('d-none');
                    mainNotification.classList.replace('alert-dark', 'alert-danger');

                    if (error.response && error.response.data && error.response.data.message) {
                        notificationMessage.innerHTML = error.response.data.message;
                    } else {
                        notificationMessage.innerHTML = 'Gagal terhubung ke server. Pastikan API backend berjalan.';
                    }
                })
                .finally(function () {
                    btnSubmit.innerHTML = 'Selesaikan Pemesanan';
                    btnSubmit.disabled = false;
                });
        });
    </script>

<?php
get_footer();