@extends('admin.template')
@section('event','active')
@section('konten')
<div class="section-body">
  <div class="row">
        <div class="col-12">
          <div class="card">
              
            <div class="card-header">
                <div>
                    <h4>Agenda Baru</h4>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-striped" >
                    <thead>
                      <tr>
                        <th style="width: 25%">Judul Agenda</th>
                        <th style="width: 25%">Waktu</th>
                        <th style="width: 25%">Kategori</th>
                        <th style="width: 25%">Gambar</th>
                      </tr>
                    </thead>
                    <tbody id="wdhinfo" >
                      <form method="POST" action="{{ url('/postEvent') }}" enctype="multipart/form-data">
                      @csrf
                        <tr>
                          <th>
                            <input class="form-control" style="width: 100%" type="text" name="event" id="">
                          </th>
                          <th>
                            <input class="form-control" style="width: 100%" type="datetime-local" name="time" id="">
                          </th>
                          <th>
                            <select name="kategori" id="" class="form-control">
                              <option value=""> Pilih Salah Satu Kategori </option>
                              <option value="Live Music"> Live Music </option>
                              <option value="Nobar"> Nobar </option>
                              <option value="Esport"> Esport </option>
                            </select>
                          </th>
                          <th>
                            <input type="file" name="image">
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
                    <h4>Daftar Agenda Acara</h4>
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
                      <th>Judul Agenda</th>
                      <th>Waktu</th>
                      <th>Kategori</th>
                      <th>Tindakan</th>
                    </tr>
                  </thead>
                  <tbody>
                      @php
                        $no = 1;
                    @endphp
                    @foreach ($event as $item)
                      @if(isset($_GET["editEvent"]) && $_GET["editEvent"] == $item->id)   
                      <tr>
                          <td> {{ $no++ }}</td>
                          <form method="POST" action="{{ url('/ubhEvent') }}" enctype="multipart/form-data">
                          @csrf
                          <td>
                            <input type="text" style="display: none;" name="id" id="" value="{{ $item->id }}">
                            <input class="form-control" type="text" name="namaEvent" id="" value="{{ $item->name }}">
                          </td>
                          <td style="font-weight: bold">
                            <input class="form-control" type="datetime-local" name="waktu" id="" value="{{ $item->time }}">
                          </td>
                          <td>
                            <select name="kategori" id="" class="form-control">
                              <option value="{{ $item->category }}"> {{ $item->category }} </option>
                              <option value="Live Music"> Live Music </option>
                              <option value="Nobar"> Nobar </option>
                              <option value="Esport"> Esport </option>
                            </select>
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
                          <td>{{ $item->name }}</td>
                          {{-- strftime('%Y-%m-%dT%H:%M:%S', strtotime($my_datetime_input)) --}}
                          <td>Tanggal {{ strftime('%d-%m-%Y', strtotime($item->time)) }} <br> Jam {{ strftime('%H:%M', strtotime($item->time)) }}</td>
                          <td>{{ $item->category }}</td>
                          <td style="display: flex;">
                            <a href="?editEvent={{$item->id}}" class="btn btn-primary mr-2">Edit</a>
                            <form method="POST" action="{{ url('/hpsEvent') }}" enctype="multipart/form-data">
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
