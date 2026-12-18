@extends('admin.template')
@section('announcement','active')
@section('konten')
<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card">
              
                <div class="card-header">
                    <div>
                        <h4>Pemberitahuan Baru</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" >
                          <thead>
                            <tr>
                              <th style="width: 35%">Judul Pemberitahuan</th>
                              <th style="width: 65%">Penjelasan</th>
                            </tr>
                          </thead>
                          <tbody id="wdhinfo" >
                            <form method="POST" action="{{ url('/postAnnouncement') }}" enctype="multipart/form-data">
                            @csrf
                              <tr>
                                <th>
                                  <input class="form-control" style="width: 100%" type="text" name="title" id="">
                                </th>
                                <th>
                                  <input class="form-control" style="width: 100%" type="text" name="desc" id="">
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
                    <h4>Daftar Pemberitahuan</h4>
                </div>
            </div>

            <div class="card-body mt-2">
              <div class="table-responsive">
                <table class="table table-striped" id="table-1">
                  <thead>
                    <tr>
                      <th class="text-center" style="width: 5%">
                        No.
                      </th>
                      <th>Judul Pemberitahuan</th>
                      <th>Penjelasan</th>
                      <th>Tindakan</th>
                    </tr>
                  </thead>
                  <tbody>
                      @php
                        $no = 1;
                    @endphp
                    @foreach ($announcement as $item)
                      @if(isset($_GET["editEvent"]) && $_GET["editEvent"] == $item->id)   
                      <tr>
                          <td> {{ $no++ }}</td>
                          <form method="POST" action="{{ url('/ubhAnnouncement') }}" enctype="multipart/form-data">
                          @csrf
                          <td>
                            <input type="text" style="display: none;" name="id" id="" value="{{ $item->id }}">
                            <input class="form-control" type="text" name="title" id="" value="{{ $item->title }}">
                          </td>
                          <td style="font-weight: bold">
                            <input class="form-control" type="text" name="desc" id="" value="{{ $item->text }}">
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
                          <td>{{ $item->title }}</td>
                          <td>{{ $item->text }}</td>
                          <td style="display: flex;">
                            <a href="?editEvent={{$item->id}}" class="btn btn-primary mr-2">Edit</a>
                            <form method="POST" action="{{ url('/hpsAnnouncement') }}" enctype="multipart/form-data">
                              @csrf
                              <input type="text" style="display: none;" name="id" id="" value="{{ $item->id }}">
                              <input type="text" style="display: none;" name="name" id="" value="{{ $item->title }}">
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
