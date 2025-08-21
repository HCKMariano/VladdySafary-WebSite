<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <hr class="my-0" />
            <div class="card-body">
                <h3>{{ isset($data) ? 'Atualizar serviço "' . $data->title . '"' : 'Cadastrar serviço' }}</h3>
                <hr>
                <div class="row">

                    <div class="form-group mb-3 col-md-8">
                        <label for="name" class="form-label">Destino</label>
                        <input type="text" name="title" id="title"
                            value="{{ isset($data->title) ? $data->title : old('title') }}" class="form-control"
                            placeholder="Destino">
                    </div>

                    <div class="form-group mb-3 col-md-4">
                        <label for="name" class="form-label">Duração</label>
                        <input type="text" name="duration" id="price"
                            value="{{ isset($data->duration) ? $data->duration : old('duration') }}" class="form-control"
                            placeholder="Duração">
                    </div>

                    <div class="form-group mb-3 col-md-8">
                        <label for="name" class="form-label">Inclui</label>
                        <input type="text" name="description" id="description"
                            value="{{ isset($data->duration) ? $data->description : old('description') }}" class="form-control"
                            placeholder="Descrição da inclusão de serviço">
                    </div>

                    <div class="form-group mb-3 col-md-4">
                        <label for="name" class="form-label">Preço</label>
                        <input type="text" name="price" id="price"
                            value="{{ isset($data->price) ? $data->price : old('price') }}" class="form-control"
                            placeholder="Preço Unitário">
                    </div>
                    
                    <div class="mb-3 col-md-12">
                        <button type="submit"
                            class="btn btn-primary me-2">{{ isset($data) ? 'Atualizar' : 'Cadastrar' }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
