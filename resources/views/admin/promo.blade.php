@extends('admin.template')
@section('promo','active')
@section('konten')
<div class="section-body">
<div class="row">
        <div class="col-12">
          <div class="card">
              
            <div class="card-header">
                <div>
                    <h4>Masukkan Text Promosi</h4>
                </div>
                <form method="POST" action="{{ url('/statusPromo') }}" enctype="multipart/form-data">
                @csrf
                  @foreach ($promo as $item)
                    @if($item->status == "active")   
                      <button type="submit" class="btn btn-danger" name="param" value="non">Matikan Banner</button>
                    @else
                      <button type="submit" class="btn btn-success" name="param" value="active">Aktifkan Banner</button>
                    @endif
                  @endforeach
                </form>
            </div>

            <div class="card-body">
              <form method="POST" action="{{ url('/postPromo') }}" enctype="multipart/form-data">
              @csrf
                <textarea name="promoText" style="width: 100%;"></textarea>
                <div class="mt-2"style="text-align: left">
                <button class="btn-primary" style="width:10%;" type="submit">Simpan</button>
              </form>
            </div>

            <div class="banner" 
            style="    height: 150px;
            overflow: hidden;
            background: linear-gradient(91.8deg, #75381C -0.81%, #FE6F2D 158.59%);
            border-radius: 10px;
            position: relative;
            margin-top: 29px;">
              <img src='{{ asset('cafe/banner.png') }}'
                alt="banner" 
                style="    width: 247px;
                position: absolute;
                right: -55px;
                bottom: -37px;">
              @foreach ($promo as $item)
                <p style="word-wrap: break-word;
                color: navajowhite;
                /* width: 506px; */
                padding: 10px 209px 10px 25px;">{{$item->text}}</p>
              @endforeach
            </div>

            @foreach ($promo as $item)
              @if($item->status == "active")   
                <div class="alert alert-success mt-3 font-weight-bold" role="alert">
                  Banner Sedang Aktif.
                </div>
              @else
              <div class="alert alert-danger mt-3 font-weight-bold" role="alert">
                Banner Sedang Tidak Aktif.
              </div>
              @endif
            @endforeach
            
          </div>
        </div>
      </div>
    </div>

    
@endsection
