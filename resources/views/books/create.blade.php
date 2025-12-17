<h1 class="form-title">Tambah Buku</h1>

<form action="/books" method="POST" class="add-book-form">
    @csrf

    <div class="form-group">
        <label>Kode Buku</label>
        <input type="text" name="kode_buku" placeholder="Contoh: BK001">
    </div>

    <div class="form-group">
        <label>Judul</label>
        <input type="text" name="judul" placeholder="Judul buku">
    </div>

    <div class="form-group">
        <label>Penulis</label>
        <input type="text" name="penulis" placeholder="Nama penulis">
    </div>

    <div class="form-group">
        <label>Penerbit</label>
        <input type="text" name="penerbit" placeholder="Nama penerbit">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun" placeholder="2024">
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" placeholder="10">
        </div>
    </div>

    <button type="submit" class="btn-submit">Simpan Buku</button>
</form>

<style>
body {
    background-color: #eef2f7;
    font-family: 'Segoe UI', sans-serif;
}

.form-title {
    text-align: center;
    margin-top: 40px;
    color: #333;
}

.add-book-form {
    max-width: 500px;
    margin: 25px auto;
    padding: 30px;
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 15px;
}

.form-group label {
    font-size: 13px;
    margin-bottom: 6px;
    color: #555;
}

.form-group input {
    padding: 11px 12px;
    border: 1px solid #dcdcdc;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.form-group input:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
    outline: none;
}

.form-row {
    display: flex;
    gap: 15px;
}

.form-row .form-group {
    flex: 1;
}

.btn-submit {
    width: 100%;
    margin-top: 20px;
    padding: 13px;
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(79,70,229,0.3);
}
</style>
