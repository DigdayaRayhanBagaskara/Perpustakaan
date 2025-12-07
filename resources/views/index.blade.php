@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card p-4 shadow">
                <div class="card-header">
                    List Teratas Peminjaman Buku
                </div>

                <div class="card-body">
                <table class="table table-striped table-hover data" id="data">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Buku</th>
                                <th class="text-center">Deskripsi</th>
                                <th class="text-center">Penerbit</th>
                                <th class="text-center">Tahun Terbit</th>
                                <th class="text-center">Total Pinjam</th>   
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $book)
                                <tr>
                                    <th class="text-center">{{ $loop->iteration }}</th>
                                    <th>{{ $book->judul_buku }}</th>
                                    <th>{{ $book->keterangan }}</th>
                                    <th>{{ $book->penerbit }}</th>
                                    <th>{{ $book->tahun_terbit }}</th>
                                    <th class="text-center">{{ $book->total_peminjaman }}</th>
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
    <script type="text/javascript">
	$(document).ready(function(){
		$('.data').DataTable();
	});
    </script>
@stop