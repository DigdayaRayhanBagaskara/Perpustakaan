@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card p-4 shadow">
                <div class="card-header">
                    <table>
                        <tr>
                            <td><h3>List Peminjaman Buku</h3></td>
                        </tr>
                        <tr>
                            <a href="{{ route('peminjamans.create') }}" class="btn btn-primary btn-xs float-right">Buat Peminjaman Baru</a>
                        </tr>
                    </table>
                </div>

                <div class="card-body">
                    <table class="table table-responsive table-striped table-hover" id="dataTable">
                        <thead>
                            <tr>
                                <th>Buku</th>
                                <th>Nama Mahasiswa/Siswa</th>
                                <th>Tanggal Pinjam</th>
                                <th>Status Peminjaman</th>
                                <th>Tanggal Kembali</th>
                                <th>Durasi Peminjaman</th>
                                <th>Durasi Telat</th>
                                <th>Denda</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peminjamans as $peminjaman)
                            <tr>
                                <th>{{ $peminjaman->book->judul_buku }}</th>
                                <th>{{ $peminjaman->user->name }}</th>
                                <th>{{\Carbon\Carbon::create($peminjaman->tgl_pinjam)->format('d/m/Y')}}</th>
                                <th class="text-center">
                                    @if($peminjaman->status == 'N')
                                    <form action="/status_peminjaman/{{$peminjaman->id}}" method="post">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="btn btn-success" name="submit"
                                            onclick="return confirm('Status Peminjaman akan diubah menjadi Sudah Kembali!')">Konfirmasi</button>
                                    </form>
                                    @else
                                    Sudah Kembali
                                    @endif
                                </th>
                                <th>{{\Carbon\Carbon::create($peminjaman->tgl_kembali)->format('d/m/Y')}}</th>
                                <th>
                                    <?php 
                                            $datetime2 = date('d', strtotime($peminjaman->tgl_kembali)) ;
                                            $datenow = date("d");
                                            $durasi = ($datenow - $datetime2) ;
                                            $durasi_telat = $durasi-5;
                                        ?>
                                    {{$durasi}} Hari
                                </th>
                                <th>

                                    @if ($durasi > 5 )
                                    {{ $durasi_telat }} Hari
                                    @else
                                    0 Hari
                                    @endif
                                </th>
                                <th>
                                    @if ($durasi > 5)
                                    <?php $denda = abs($durasi_telat) * 500 ; ?>
                                    Rp. {{number_format($denda) }},-
                                    @else
                                    0
                                    @endif
                                </th>
                                <th class="text-center d-flex">
                                    <form action="{{ route('peminjamans.destroy', $peminjaman->id)}}" method="post">
                                        @csrf
                                        @method('delete')
                                        <a href="{{ route('peminjamans.edit', $peminjaman->id)}}"
                                        class="btn btn-xs btn-warning">Edit</a>
                                        <button class="btn btn-xs btn-danger">Delete</button>
                                    </form>
                                </th>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('style')
<link rel="stylesheet" href="{{ url('css/dataTables.bootstrap.css') }}">
@stop

@section('script')
<script src="{{ url('js/jquery.dataTables.js') }}"></script>
<script src="{{ url('js/dataTables.bootstrap.js') }}"></script>
<script>
    $(window).ready(function () {
        $('table').DataTable();
    });
</script>
@stop