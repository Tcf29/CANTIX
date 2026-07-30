@extends("admin.adminbase")
@section("title",$menu->exists? "Modifier un menu - cantiX":"Créer un menu - cantiX")
@section("content")

<div class="w-full min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4 md:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('all-menu') }}" class="text-[#F39C12] hover:text-[#E67E22] transition-colors">
                    <i class="fa-solid fa-arrow-left text-2xl"></i>
                </a>
                <h1 class="text-4xl md:text-5xl font-black text-gray-800">
                    {{$menu->exists ? "Modifier le menu" : "Créer un nouveau menu"}}
                </h1>
            </div>
            <p class="text-gray-600 text-lg ml-14">{{$menu->exists ? "Mettez à jour les détails du menu" : "Remplissez les informations du menu"}}</p>
        </div>

        <!-- Alert Messages -->
        @if(session("success"))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 rounded-lg p-4 shadow-md">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-2xl text-green-500"></i>
                <div>
                    <p class="text-green-900 font-bold text-lg">Succès!</p>
                    <p class="text-green-700">{{session("success")}}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Form Container -->
        <form method="post" enctype="multipart/form-data" action="{{ route($menu->exists? "edit-menu":"create-menu", ["menu"=>$menu->id]) }}" class="bg-white rounded-2xl shadow-xl p-8 md:p-10">
            @csrf
            
            <div class="space-y-8">
                <!-- Nom du menu -->
                <div>
                    <label for="nom" class="block text-lg font-bold text-gray-800 mb-3">
                        <i class="fa-solid fa-list mr-2 text-[#F39C12]"></i>Nom du menu
                    </label>
                    <input 
                        type="text" 
                        name="menu" 
                        id="nom" 
                        placeholder="Ex: Ndolé à la viande" 
                        class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-[#F39C12] focus:ring-2 focus:ring-orange-200 outline-none transition-all text-lg" 
                        value="{{old('menu',$menu->name_menu)}}"
                        required
                    >
                    @error("menu")
                    <p class="mt-2 text-red-500 font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-exclamation-circle"></i>{{$message}}
                    </p>
                    @enderror
                </div>

                <!-- Sélection du Prestataire -->
                <div>
                    <label for="id_prestataire" class="block text-lg font-bold text-gray-800 mb-3">
                        <i class="fa-solid fa-chef-hat mr-2 text-[#F39C12]"></i>Prestataire responsable
                    </label>
                    <select 
                        name="id_prestataire" 
                        id="id_prestataire" 
                        class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-[#F39C12] focus:ring-2 focus:ring-orange-200 outline-none transition-all text-lg" 
                        required
                    >
                        <option value="" selected disabled>-- Sélectionner un prestataire --</option>
                        @foreach($prestataires as $prestataire)
                        <option 
                            @selected(in_array($prestataire->id,[old("id_prestataire"),$menu->exists? $menu->prestataire->id:""]))
                            value="{{$prestataire->id}}"
                        >
                            {{mb_strtoupper($prestataire->name)}} {{mb_strtoupper($prestataire->surname)}}
                        </option>
                        @endforeach
                    </select>
                    @error("id_prestataire")
                    <p class="mt-2 text-red-500 font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-exclamation-circle"></i>{{$message}}
                    </p>
                    @enderror
                </div>

                <!-- Photo Upload -->
                <div>
                    <label for="photo" class="block text-lg font-bold text-gray-800 mb-3">
                        <i class="fa-solid fa-image mr-2 text-[#F39C12]"></i>Photo du menu
                    </label>
                    
                    <div id="photo-dropzone" class="flex flex-col gap-6 items-center justify-center border-3 border-dashed border-gray-300 hover:border-[#F39C12] rounded-2xl p-8 md:p-12 w-full transition-all duration-300 cursor-pointer bg-gray-50 hover:bg-orange-50">
                        <div class="text-center">
                            <i class="fa-solid fa-cloud-arrow-up text-6xl text-[#F39C12] mb-3"></i>
                            <p class="text-gray-800 font-semibold text-lg">Glissez-déposez l'image ici</p>
                            <p class="text-gray-600 text-sm mt-1">ou cliquez pour sélectionner une image</p>
                        </div>
                        <button 
                            type="button" 
                            id="select-photo" 
                            class="bg-[#F39C12] text-white px-8 py-3 font-bold text-lg rounded-xl hover:bg-[#E67E22] transition-all transform hover:scale-105 flex items-center gap-2"
                        >
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span>Sélectionner une image</span>
                        </button>
                        <input type="file" name="photo" id="photo" class="hidden" accept="image/*">
                        <p class="text-gray-500 text-xs mt-2">JPG, PNG jusqu'à 2MB</p>
                    </div>

                    @error("photo")
                    <p class="mt-2 text-red-500 font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-exclamation-circle"></i>{{$message}}
                    </p>
                    @enderror

                    <!-- Image Preview -->
                    <div id="photo-preview" class="mt-6 flex justify-center">
                        <img 
                            src="{{$menu->imageUrl()}}" 
                            id="preview" 
                            alt="aperçu du menu" 
                            @class(["w-full md:w-96 h-64 object-cover rounded-2xl shadow-lg border-4 border-[#F39C12]", "hidden" => !$menu->exists])
                        />
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6 border-t-2 border-gray-200">
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-[#F39C12] to-[#E67E22] text-white px-8 py-4 font-bold text-lg md:text-xl rounded-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 flex items-center justify-center gap-3"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{$menu->exists ? "Mettre à jour le menu" : "Créer le menu"}}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Photo upload handling
    const photoDropzone = document.getElementById('photo-dropzone');
    const photoInput = document.getElementById('photo');
    const selectPhotoBtn = document.getElementById('select-photo');
    const preview = document.getElementById('preview');

    selectPhotoBtn.addEventListener('click', (e) => {
        e.preventDefault();
        photoInput.click();
    });

    photoInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            displayImage(file);
        }
    });

    photoDropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        photoDropzone.classList.add('border-[#F39C12]', 'bg-orange-50');
    });

    photoDropzone.addEventListener('dragleave', () => {
        photoDropzone.classList.remove('border-[#F39C12]', 'bg-orange-50');
    });

    photoDropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        photoDropzone.classList.remove('border-[#F39C12]', 'bg-orange-50');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            photoInput.files = e.dataTransfer.files;
            displayImage(file);
        }
    });

    function displayImage(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
</script>

@endsection