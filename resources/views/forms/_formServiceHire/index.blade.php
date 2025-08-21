<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <hr class="my-0" />
            <div class="card-body">
                <h3>{{ isset($data) ? 'Atualizar aluguel de serviço "' . $data->description . '"' : 'Cadastrar aluguel de serviço' }}</h3>
                <hr>
                <div class="row">

                    <div class="form-group mb-3 col-md-12">
                        <label for="name" class="form-label">Descrição</label>
                        <input type="text" name="description" id="description"
                            value="{{ isset($data->description) ? $data->description : old('description') }}" class="form-control"
                            placeholder="Descrição do serviço de aluguel">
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
