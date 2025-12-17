<h1 class="page-title">📖 Pinjam Buku</h1>

<form action="/borrowings" method="POST" class="borrow-form">
    @csrf

    <div class="form-group">
        <label for="member_id">Anggota</label>
        <select name="member_id" id="member_id">
            <option value="">-- Pilih Anggota --</option>
            @foreach($members as $m)
                <option value="{{ $m->id }}">{{ $m->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="book_id">Buku</label>
        <select name="book_id" id="book_id">
            <option value="">-- Pilih Buku --</option>
            @foreach($books as $b)
                <option value="{{ $b->id }}">
                    {{ $b->judul }} (stok: {{ $b->stok }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="tanggal_kembali">Tanggal Kembali</label>
        <input type="date" name="tanggal_kembali" id="tanggal_kembali">
    </div>

    <button type="submit" class="btn-submit">
        📚 Pinjam Buku
    </button>
</form>

<style>
.page-title {
    text-align: center;
    margin-top: 30px;
    margin-bottom: 20px;
    color: #1f2937;
    font-weight: 600;
}

.borrow-form {
    max-width: 420px;
    margin: auto;
    padding: 30px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    gap: 18px;
    font-family: 'Segoe UI', system-ui, sans-serif;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group label {
    font-size: 13px;
    font-weight: 600;
    color: #374151;
}

.borrow-form select,
.borrow-form input[type="date"] {
    padding: 11px 12px;
    border: 1px solid #d1d5db;
    border-radius: 10px;
    font-size: 14px;
    background-color: #f9fafb;
    transition: all 0.25s ease;
}

.borrow-form select:focus,
.borrow-form input[type="date"]:focus {
    border-color: #6366f1;
    background-color: #fff;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
    outline: none;
}

.btn-submit {
    margin-top: 10px;
    padding: 13px;
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(99,102,241,0.35);
}
</style>
