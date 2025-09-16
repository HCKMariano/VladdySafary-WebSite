<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h3 class="text-lg font-semibold mb-4">{{ isset($data) ? 'Atualizar' : 'Cadastrar' }}</h3>
    <hr>
    <div class="grid grid-cols-3 md:grid-cols-3 gap-6">
        <div>
            <label class="block text-gray-700 mb-2">Categoria</label>
            <select class="w-full border rounded-lg px-4 py-2" name="category">
                <option disabled>Selecionar categoria</option>
                <option value="Automovél">Automovél</option>
                <option value="Motorizada">Motorizada</option>
                <option value="Outros">Outros</option>
            </select>
        </div>
        <div>
            <label class="block text-gray-700 mb-2">Província</label>
            <select class="w-full border rounded-lg px-4 py-2" name="province">
                <option disabled>Selecionar província</option>
                <option value="Luanda">Luanda</option>
                <option value="Cabinda">Cabinda</option>
                <option value="Bengo">Bengo</option>
                <option value="Huambo">Huambo</option>
            </select>
        </div>
        <div>
            <label class="block text-gray-700 mb-2">Localização</label>
            <input type="text" name="localization" value="{{ isset($data->localization) ? $data->localization : old('localization') }}" class="w-full border rounded-lg px-4 py-2" placeholder="Informar a localização...">
        </div>
    </div>
    
<div class="grid grid-cols-3 md:grid-cols-3 gap-6">
    <div>
        <label class="block text-gray-700 mb-2">Marca</label>
        <input type="text" name="brand" value="{{ isset($data->brand) ? $data->brand : old('brand') }}" class="w-full border rounded-lg px-4 py-2" placeholder="ABC1D23">
    </div>
    <div>
        <label class="block text-gray-700 mb-2">Modelo</label>
        <input type="text" name="model" value="{{ isset($data->model) ? $data->model : old('model') }}" class="w-full border rounded-lg px-4 py-2" placeholder="Ex: Honda Civic 2020">
    </div>
    <div>
        <label class="block text-gray-700 mb-2">Cor</label>
        <input type="text" name="colour" value="{{ isset($data->colour) ? $data->colour : old('colour') }}" class="w-full border rounded-lg px-4 py-2" placeholder="Ex: Preta">
    </div>
</div>

<div class="grid grid-cols-3 md:grid-cols-3 gap-6">                        
    <div>
        <label class="block text-gray-700 mb-2">Ano de Fabrico</label>
        <input type="number" name="madeyear" value="{{ isset($data->madeyear) ? $data->madeyear : old('madeyear') }}" class="w-full border rounded-lg px-4 py-2" placeholder="Ex: 9999">
    </div>
    <div>
        <label class="block text-gray-700 mb-2">Preço Unitário</label>
        <input type="number" name="unitprice" value="{{ isset($data->unitprice) ? $data->unitprice : old('unitprice') }}" class="w-full border rounded-lg px-4 py-2" placeholder="Ex: 9999">
    </div>
    <div>
        <label class="block text-gray-700 mb-2">Selecionar imagem de capa</label>
        <input type="file" name="image" class="w-full border rounded-lg px-4 py-2">
    </div>
</div>
    
<div class="grid grid-cols-1 md:grid-cols-1 gap-6">                        
        <div>
            <h1 class="block text-gray-700 mb-2">Corpo da descrição</h1>
            <textarea name="body" class="w-full border rounded-lg px-4 py-2" placeholder="Descrever com claresa..." style="min-height:300px; min-width:100%">{{ isset($data->body) ? $data->body : old('body') }}</textarea>
        </div>
</div>

    <div class="mt-6 flex justify-end">
        <button class="bg-indigo-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg flex items-center">
            {{ isset($data) ? 'Atualizar' : 'Cadastrar' }}
        </button>
    </div>

</div>

<!-- Recent Reports -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="p-6 border-b mb-3">
        <h3 class="text-lg font-semibold">Área de Informações mais Detalhadas</h3>
    </div>
    <div class="grid grid-cols-3 md:grid-cols-3 gap-6">
        <div>
            <label class="block text-gray-700 mb-2">N.º de Lugar:</label>
            <input type="text" name="placenumb" value="{{ isset($data->placenumb) ? $data->placenumb : old('placenumb') }}" class="w-full border rounded-lg px-4 py-2" placeholder="Informar número de lugares...">
        </div>
        <div>
            <label class="block text-gray-700 mb-2">N.º de Porta</label>
            <input type="text" name="doornumb" value="{{ isset($data->doornumb) ? $data->doornumb : old('doornumb') }}" class="w-full border rounded-lg px-4 py-2" placeholder="Informar número de portas...">
        </div>
        <div>
            <label class="block text-gray-700 mb-2">Kilometragem (KM)</label>
            <input type="text" name="kilometer" value="{{ isset($data->kilometer) ? $data->kilometer : old('kilometer') }}" class="w-full border rounded-lg px-4 py-2" placeholder="informar kilometragem percorrido...">
        </div>
</div>
    
<div class="grid grid-cols-3 md:grid-cols-3 gap-6">
    <div>
        <label class="block text-gray-700 mb-2">Negociavél</label>
        <select class="w-full border rounded-lg px-4 py-2" name="conditionterms">
            <option disabled>Selecionar o termo de negociação</option disabled>
            <option>Sim</option>
            <option>Não</option>
        </select>
    </div>
    <div>
        <label class="block text-gray-700 mb-2">Combustível</label>
        <select class="w-full border rounded-lg px-4 py-2" name="fioultype">
            <option disabled>Selecionar o tipo de combustível</option disabled>
            <option value="Gasolina">Gasolina</option>
            <option value="Gasóleo">Gasóleo</option>
            <option value="Eléctrico">Eléctrico</option>
            <option value="Hibrido">Hibrido</option>
            <option value="Outros">Outros</option>
        </select>
    </div>
</div>