        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <hr class="my-0" />
                    <div class="card-body">
                        <h3>{{ isset($data) ? 'Atualizar Tipo de pacote "' . $data->description . '"' : 'Cadastrar' }}</h3>
                        <hr>
                        <div class="row">
                            <div class="form-group mb-3 col-md-12">
                                <label for="name" class="form-label">Descrição</label>
                                <input class="form-control" type="text" id="description" name="description"
                                    value="{{ isset($data->description) ? $data->description : old('description') }}"
                                    placeholder="Informar a descrição" autofocus />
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
