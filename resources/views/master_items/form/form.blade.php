<form method="POST" enctype="multipart/form-data">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required  value="{{$item->nama ?? ''}}">
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required  value="{{$item->harga_beli ?? ''}}">
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control" name="laba" required  value="{{$item->laba ?? ''}}">
    </div>

    @php $selected = $item->supplier ?? ''; @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Tokopaedi') selected @endif value="Tokopaedi">Tokopaedi</option>
            <option @if($selected == 'Bukulapuk') selected @endif value="Bukulapuk">Bukulapuk</option>
            <option @if($selected == 'TokoBagas') selected @endif value="TokoBagas">TokoBagas</option>
            <option @if($selected == 'E Commurz') selected @endif value="E Commurz">E Commurz</option>
            <option @if($selected == 'Blublu') selected @endif value="Blublu">Blublu</option>
        </select>
    </div>

    @php $selected = $item->jenis ?? ''; @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Obat') selected @endif value="Obat">Obat</option>
            <option @if($selected == 'Alkes') selected @endif value="Alkes">Alkes</option>
            <option @if($selected == 'Matkes') selected @endif value="Matkes">Matkes</option>
            <option @if($selected == 'Umum') selected @endif value="Umum">Umum</option>
            <option @if($selected == 'ATK') selected @endif value="ATK">ATK</option>
        </select>
    </div>

    <div class="form-group">
        <label>Gambar</label>
        <input class="form-control" required name="gambar" type="file" id="formFile">
    </div>

    <button class="btn btn-primary mt-3" type="submit">Submit</button>

</form>