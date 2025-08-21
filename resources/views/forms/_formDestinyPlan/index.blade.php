                <div class="container justify-content-center mt-4 mb-5">
                    <div class="row align-items-center mx-0">
                        <div class="col-lg-12 my-2 col-md-12 col-12">
                            <div class="card row align-items-center">
                                <div class="card-body">
                                    <div class="row">
                                        <h3>Pacote de Destino: "{{ $data->title }}"</h3>
                                        <hr>
                                        <div class="form-group col-md-6 mb-3">
                                            <label for="name" class="form-label">Tipo de pacote</label>
                                            <select class="form-control" name="fk_idPackageType" id="fk_idPackageType">
                                                <option disabled>--- Selecione o tipo de pacote ---</option>
                                                @if (!empty($packageType))
                                                    @foreach ($packageType as $item)
                                                    <option value="{{ isset($item->description) ? $item->description : old('description') }}">
                                                        {{ $item->description }}
                                                    </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>

                                        <div class="form-group mb-3 col-md-6">
                                            <label for="name" class="form-label">Preço do Pacote</label>
                                            <input class="form-control" type="text" id="price" name="price"
                                                placeholder="Informar o preço do pacote" autofocus />
                                        </div>

                                        <div class="form-group mb-3 col-md-6">
                                            <label for="name" class="form-label">N.º de Pessoa:</label>
                                            <input class="form-control" type="number" id="personnumber" name="personnumber"
                                                placeholder="Informar o número de pessoa" autofocus />
                                        </div>

                                        <div class="form-group mb-3 col-md-6">
                                            <label for="name" class="form-label">Distânica:</label>
                                            <input class="form-control" type="text" id="distance" name="distance"
                                                placeholder="Informar a distância" autofocus />
                                        </div>

                                        <div class="form-group mb-3 col-md-6">
                                            <label for="name" class="form-label">Tempo útil:</label>
                                            <input class="form-control" type="text" id="safetime" name="safetime"
                                                placeholder="Informar o tempo útil" autofocus />
                                        </div>

                                        <div class="form-group mb-3 col-md-6">
                                            <label for="name" class="form-label">Acomodação:</label>
                                            <input class="form-control" type="text" id="acommodation" name="acommodation"
                                                placeholder="Informar a acomodação" autofocus />
                                        </div>

                                        <div class="form-group mb-3 col-md-12">
                                            <h5 class="card-title">Corpo da Matéria</h5>
                                            <p>Digite o corpo da matéria</p>
                                            <!-- Create the editor container -->
                                            <textarea name="body" id="editor1" style="min-height:300px; min-width:100%">
                                            </textarea>
                                        </div>
                                        
                                        <div class="mb-3 col-md-12">
                                            <button type="submit"
                                                class="btn btn-primary me-2">Cadastrar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>                     
                    </div>
                </div>