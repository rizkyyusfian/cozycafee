@extends('admin.template')
@section('createUser','active')
@section('konten')
<div class="section-body">
<div class="row">
        <div class="col-12">
          <div class="card">
              
            <div class="card-header">
                <div>
                    <h4>Daftarkan Akun Baru</h4>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-striped" >
                    <thead>
                      <tr>
                        <th style="width: 25%">Nama</th>
                        <th style="width: 25%">Username</th>
                        <th style="width: 25%">Password</th>
                      </tr>
                    </thead>
                    <tbody id="wdhinfo" >
                      <form method="POST" action="{{ url('/postUser') }}" enctype="multipart/form-data">
                      @csrf
                        <tr>
                          <th>
                            <input class="form-control" style="width: 100%" type="text" name="name" id="">
                          </th>
                          <th>
                            <input class="form-control" style="width: 100%" type="text" name="username" id="">
                          </th>
                          <th>
                            <input class="form-control" style="width: 100%" type="password" name="password" id="">
                          </th>
                        </tr>
                    </tbody>
                  </table>
                        <button class="btn-primary" style="width:10%;" type="submit">Simpan</button>
                  </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
              
            <div class="card-header">
                <div>
                    <h4>Akun Terdaftar</h4>
                </div>
            </div>

            <div class="card-body mt-2">
              <div class="table-responsive">
                <table class="table table-striped" id="table-1">
                  <thead>
                    <tr>
                      <th class="text-center" style="width: 5%">
                        #
                      </th>
                      <th>Nama</th>
                      <th>Username</th>
                      <th>Password</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                      @php
                        $no = 1;
                    @endphp
                    @foreach ($account as $item)
                      @if(isset($_GET["editEvent"]) && $_GET["editEvent"] == $item->Id)   
                      <tr>
                          <td> {{ $no++ }}</td>
                          <form method="POST" action="{{ url('/ubhUser') }}" enctype="multipart/form-data">
                          @csrf
                          <td>
                            <input type="text" style="display: none;" name="id" id="" value="{{ $item->Id }}">
                            <input class="form-control" type="text" name="name" id="" value="{{ $item->nama }}">
                          </td>
                          <td style="font-weight: bold">
                            <input class="form-control" type="text" name="username" id="" value="{{ $item->username }}">
                          </td>
                          <td style="font-weight: bold">
                            <input class="form-control" type="password" name="password" id="" value="" placeholder="Masukkan Password">
                          </td>
                          <td style="display: flex;">
                              <button type="submit" class="btn btn-success mr-2" >Simpan</button>
                            </form>
                              <a href="?" class="btn btn-danger mr-2">Cancel</a>
                          </td>
                        </tr>
                        @else
                        <tr>
                          <td> {{ $no++ }}</td>
                          <td>{{ $item->nama }}</td>
                          <td>{{ $item->username }}</td>
                          <td>*****</td>
                          <td class="h-100" style="display: flex;">
                            <a href="?editEvent={{$item->Id}}" class="btn btn-primary mr-2"> Edit</a>
                            @if(session()->get('role') !== $item->kategori)
                            <form method="POST" action="{{ url('/hpsUser') }}" enctype="multipart/form-data">
                              @csrf
                              <input type="text" style="display: none;" name="id" id="" value="{{ $item->Id }}">
                              <input type="text" style="display: none;" name="name" id="" value="{{ $item->nama }}">
                              <button type="submit" class="btn btn-danger" ><i class="fa fa-trash"></i> Hapus</button>
                            </form>
                            @endif
                          </td>
                        </tr>
                        @endif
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
