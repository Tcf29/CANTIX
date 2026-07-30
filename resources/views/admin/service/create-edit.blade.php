@extends("admin.adminbase")
@section("title",$service->exists? "modifier un service - cantiX":"Créer un service cantiX")
@section("content")
   <div class="flex flex-col items-center gap-6 px-8 py-4">
        <h1 class="text-2xl font-bold">{{$service->exists? "Modifier":"Créer"}} un service</h1>
        <p class="text-center font-medium">Ici vous pouvez {{$service->exists? "modifier un service existant":"céer un nouveau service"}}</p>
    </div>
    @if(session("success"))
    <div class="px-16 py-4 flex justify-center items-center">
        <div class="text-white text-[20px] font-bold  bg-green-500 rounded-xl w-full px-2 py-5">{{session("success")}}</div>
    </div>
    @endif
    <form method="post" action={{route( $service->exists ? 'save-service':'store-service',["service"=>$service->id])}}>
        @method("post")
        @csrf
        <div class="flex flex-col gap-6 px-16 py-7">
            <div class="flex flex-col gap-2">
                <label for="nom" class="text-[18px] font-medium">Nom du service</label>
                <input type="text" name="nom_service" id="nom" placeholder="Entrer le nom du service" class="border-2 border-gray-300 p-3 rounded-xl w-full" required  value="{{old('nom_service',$service->nom_service)}}">
                @error("nom_service")
                <div class="text-red-500 font-bold text-[20px]">{{$message}}</div>
                @enderror
            </div>
            <button type="submit" class="bg-[#F39C12] text-white p-3 font-bold text-[20px] rounded-xl hover:bg-[#cf8205] transition-all cursor-pointer"><i class="fa-classic fa-solid fa-floppy-disk"></i>{{$service->exists? " Modifier":" Enregister"}}</button>
        </div>
    </form>
@endsection