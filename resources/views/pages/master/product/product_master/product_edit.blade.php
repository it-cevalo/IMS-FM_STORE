@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Master Data Barang</h6>
    </div>
    <div class="card-body">
        @if(\Session::has('error'))
        <div class="alert alert-danger">
            <span>{{ \Session::get('error') }}</span>
            <button type="button" class="close" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @elseif(\Session::has('success'))
        <div class="alert alert-success">
            <span>{{ \Session::get('success') }}</span>
            <button type="button" class="close" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif
        <form id="formUpdate" action="{{ route('product.update', $products->id) }}" method="POST">
            @csrf
            {{ method_field('PUT') }}
            
            {{-- Kode Barang (readonly) --}}
            <div class="mb-3">
                <label for="sku">SKU</label>
                <input class="form-control" id="sku" name="sku" type="text"
                    value="{{ $products->sku }}" readonly>
            </div>
            
            <div class="mb-3">
                <label for="nama_barang">Nama</label>
                <input class="form-control" id="nama_barang" name="nama_barang" type="text" maxlength="200"
                    value="{{$products->nama_barang}}" data-nama-awal="{{ $products->nama_barang }}"
                    @if(!$can_rename) readonly @endif>
                @if($can_rename)
                <small class="form-text text-muted">
                    Mengubah nama akan dicatat ke riwayat beserta alasannya.
                </small>
                @else
                <small class="form-text text-muted">
                    Nama barang hanya dapat diubah oleh Owner dan Superadmin.
                </small>
                @endif
            </div>
            <div class="validation"></div>
            @error('nama_barang')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            @if($can_rename)
            {{-- Alasan wajib diisi, tapi hanya ketika nama benar-benar diubah --}}
            <div class="mb-3" id="wrapKeterangan" style="display:none;">
                <label for="keterangan">Alasan Perubahan Nama <span class="text-danger">*</span></label>
                <input class="form-control" id="keterangan" name="keterangan" type="text" maxlength="255"
                    placeholder="Contoh: penyesuaian nama sesuai katalog supplier">
            </div>
            @endif
            <div class="mb-3">
                <label for="exampleFormControlInput1">Tipe</label>
                <select class="form-control select2" id="search-type" name="id_type" value="{{old('id_type')}}"
                    required>
                    <option value="">....</option>
                    @forelse($product_type as $p)
                    <option value="{{$p->id}}" @if ($products->id_type == $p->id) selected @endif>{{$p->nama_tipe}}
                    </option>
                    @empty
                    @endforelse
                </select>
            </div>
            <div class="validation"></div>
            @error('id_type')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <div class="mb-3">
                <label for="exampleFormControlInput1">Satuan Barang</label>
                <select class="form-control select2" id="search-type" name="id_unit" value="{{old('id_unit')}}" required>
                    <option value="">....</option>
                    @forelse($product_unit as $p)
                    <option value="{{$p->id}}" @if ($products->id_unit == $p->id) selected @endif>{{$p->nama_unit}}
                    </option>
                    @empty
                    @endforelse
                </select>
            </div>
            <div class="validation"></div>
            @error('id_unit')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <div class="mb-3">
                <label for="exampleFormControlInput1">Stock Minimum</label>
                <input class="form-control" id="exampleFormControlInput1" name="stock_minimum" min="0" type="number" value="{{$products->stock_minimum}}" required>
            </div>
            <div class="validation"></div>
            @error('stock_minimum')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            {{-- <div class="mb-3">
                <label for="exampleFormControlInput1">Buy Price</label>
                <input class="form-control" id="exampleFormControlInput1" name="harga_beli" type="number" value="{{$products->harga_beli}}">
            </div>
            <div class="validation"></div>
            @error('harga_beli')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <div class="mb-3">
                <label for="exampleFormControlInput1">Sale Price</label>
                <input class="form-control" id="exampleFormControlInput1" name="harga_jual" type="number" value="{{$products->harga_jual}}">
            </div>
            <div class="validation"></div>
            @error('harga_jual')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror --}}
            {{-- <div class="mb-3">
                <label for="exampleFormControlInput1">Average Price</label>
                <input class="form-control" id="exampleFormControlInput1" name="harga_rata_rata" type="number"
                    value="{{$products->harga_rata_rata}}" placeholder="Masukkan Average Price">
            </div>
            <div class="validation"></div>
            @error('harga_rata_rata')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror --}}
            <div class="mb-3">
                <label for="exampleFormControlInput1">Status Aktif</label>
                <select class="form-control form-control-sm" name="flag_active">
                    @foreach($flag_active as $k => $v)
                    @if($products->flag_active == $k)
                    <option value="{{ $k }}" selected="">{{ $v }}</option>
                    @else
                    <option value="{{ $k }}">{{ $v }}</option>
                    @endif
                    @endforeach
                </select>
            </div>
            <div class="validation"></div>
            @error('flag_active')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror            
            <button type="button" class="btn btn-primary" id="btnUpdate">Simpan</button>
            <a href="{{route('product.index')}}" class="btn btn-dark">Kembali</a>
        </form>
    </div>
</div>

{{-- ================= RIWAYAT PERUBAHAN NAMA ================= --}}
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            Riwayat Perubahan Nama
            <span class="badge badge-secondary">{{ $name_histories->count() }}</span>
        </h6>
    </div>
    <div class="card-body">
        @if($name_histories->isEmpty())
        <p class="text-muted mb-0">Belum ada perubahan nama untuk barang ini.</p>
        @else
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead>
                    <tr>
                        <th style="width:5%;">No</th>
                        <th style="width:15%;">Waktu</th>
                        <th style="width:15%;">Diubah Oleh</th>
                        <th style="width:20%;">Nama Lama</th>
                        <th style="width:20%;">Nama Baru</th>
                        <th style="width:25%;">Alasan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($name_histories as $i => $h)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $h->created_at ? $h->created_at->format('d/m/Y H:i') : '-' }}</td>
                        <td>{{ $h->changed_by_name ?: '-' }}</td>
                        <td>{{ $h->nama_lama ?: '-' }}</td>
                        <td>{{ $h->nama_baru ?: '-' }}</td>
                        <td>{{ $h->keterangan ?: '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
<script>
    $(document).ready(function () {
        $('.select2').select2();

        // Alasan hanya muncul & diwajibkan ketika nama benar-benar berubah
        function namaBerubah() {
            let $nama = $('#nama_barang');
            if (!$nama.length || $nama.prop('readonly')) return false;
            return $nama.val().trim() !== ($nama.data('nama-awal') || '').toString().trim();
        }

        function toggleKeterangan() {
            $('#wrapKeterangan').toggle(namaBerubah());
        }

        $('#nama_barang').on('input', toggleKeterangan);
        toggleKeterangan();

        $('#btnUpdate').on('click', function () {
            if (namaBerubah() && $('#keterangan').val().trim() === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Alasan wajib diisi',
                    text: 'Silakan isi alasan perubahan nama barang.'
                }).then(() => $('#keterangan').focus());
                return;
            }

            let formData = new FormData($('#formUpdate')[0]);
            let updateUrl = $('#formUpdate').attr('action');

            $.ajax({
                url: updateUrl,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-HTTP-Method-Override': 'PUT' // Laravel expects PUT
                },
                beforeSend: function () {
                    $('#btnUpdate').prop('disabled', true).text('Updating...');
                },
                success: function (res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: res.message
                    }).then(() => {
                        window.location.href = "{{ route('product.index') }}";
                    });
                },
                error: function (xhr) {
                    $('#btnUpdate').prop('disabled', false).text('Submit');
                    let res = xhr.responseJSON;

                    if (xhr.status === 422) {
                        let errorList = '<ul style="text-align:left;">';
                        res.errors.forEach(err => {
                            errorList += `<li>${err}</li>`;
                        });
                        errorList += '</ul>';

                        Swal.fire({
                            icon: 'warning',
                            title: 'Invalid Input',
                            html: errorList
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: res && res.message ? res.message : 'Terjadi kesalahan. Silakan coba lagi.'
                        });
                    }
                }
            });
        });
        
    });
</script>
@endsection