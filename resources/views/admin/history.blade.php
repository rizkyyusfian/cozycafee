@extends('admin.template')
@section('history','active')
@section('konten')
<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card">
              
                <div class="card-header">
                    <div>
                        <h4>Riwayat Aktifitas</h4>
                    </div>
                </div>

                <div class="card-body mt-2">
                    <div class="table-responsive">
                        <table class="table table-striped" id="table-1">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%">
                                      No
                                    </th>
                                    <th>Nama Akun</th>
                                    <th>Deskripsi</th>
                                    <th>Pada</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                  $no = 1;
                                @endphp
                                @foreach ($history as $item)
                                    <tr>
                                        <td> {{ $no++ }}</td>
                                        <td>{{ $item->nama_account }}</td>
                                        <td>{{ $item->activity }}</td>
                                        <td>{{ $item->date }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    
@endsection
