@extends('admin.template')
@section('menuCafe','active')
@section('konten')
<div class="section-body">
  <div class="row">
        <div class="col-12">
          <div class="card">
              
            <div class="card-header">
                <div>
                    <h4>Menu Baru</h4>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-striped" >
                    <thead>
                      <tr>
                        <th style="width: 25%">Nama Menu</th>
                        <th style="width: 25%">Harga</th>
                        <th style="width: 20%">Kategori</th>
                        <th style="width: 20%">Gambar</th>
                        <th style="width: 10%">Best Seller</th>
                      </tr>
                    </thead>
                    <tbody id="wdhinfo" >
                      <form method="POST" action="{{ url('/postMenu') }}" enctype="multipart/form-data">
                      @csrf
                        <tr>
                          <th>
                            <input class="form-control" type="text" name="namaMenu" id="">
                          </th>
                          <th>
                            <input type="number" class="form-control currency" name="price">
                          </th>
                          <th>
                            <select name="kategori" id="" class="form-control">
                              <option value=""> Pilih Salah Satu Kategori </option>
                              <option value="Makanan"> Makanan </option>
                              <option value="Minuman"> Minuman </option>
                            </select>
                          </th>
                          <th>
                            <input type="file" name="image">
                          </th>
                          <th>
                              <input type="hidden" id="" name="tipe" value="reguler">
                              <input class="" type="checkbox" id="" name="tipe" value="best seller">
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
                    <h4>Daftar Menu</h4>
                </div>
            </div>

            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped" id="table-1">
                  <thead>
                    <tr>
                      <th class="text-center" style="width: 5%">
                        #
                      </th>
                      <th>Nama Menu</th>
                      <th>Harga</th>
                      <th>Kategori</th>
                      <th>Tipe</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                      @php
                        $no = 1;
                    @endphp
                    @foreach ($barang as $item)
                      @if(isset($_GET["editMenu"]) && $_GET["editMenu"] == $item->id)   
                      <tr>
                          <td> {{ $no++ }}</td>
                          <form method="POST" action="{{ url('/ubhMenu') }}" enctype="multipart/form-data">
                          @csrf
                          <td>
                            <input type="text" style="display: none;" name="id" id="" value="{{ $item->id }}">
                            <input class="form-control" type="text" name="namaMenu" id="" value="{{ $item->name }}">
                          </td>
                          <td style="font-weight: bold">
                            <input class="form-control" type="text" name="harga" id="" value="{{ $item->price }}">
                          </td>
                          <td>
                            <select name="kategori" id="" class="form-control">
                              <option value="{{ $item->category }}"> {{ $item->category }} </option>
                              <option value="Makanan"> Makanan </option>
                              <option value="Minuman"> Minuman </option>
                            </select>
                          </td>
                          <td>
                            @if ($item->tipe == "best seller")
                              <input type="hidden" id="" name="tipe" value="reguler">
                              <input class="" type="checkbox" id="" name="tipe" value="best seller" checked>
                            @else
                              <input type="hidden" id="" name="tipe" value="reguler">
                              <input class="" type="checkbox" id="" name="tipe" value="best seller">
                            @endif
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
                          <td>{{ ucwords($item->name) }}</td>
                          <td style="font-weight: bold">
                            Rp{{  number_format($item->price,0,",",".")  }}
                          </td>
                          <td>{{ $item->category }}</td>
                          <td>{{ ucwords($item->tipe) }}</td>
                          <td style="display: flex;">
                            <a href="?editMenu={{$item->id}}" class="btn btn-primary mr-2">Edit</a>
                            <form method="POST" action="{{ url('/hpsMenu') }}" enctype="multipart/form-data">
                              @csrf
                              <input type="text" style="display: none;" name="id" id="" value="{{ $item->id }}">
                              <input type="text" style="display: none;" name="name" id="" value="{{ $item->name }}">
                              <button type="submit" class="btn btn-danger" ><i class="fa fa-trash"></i> Hapus</button>
                            </form>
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
