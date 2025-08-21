<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <hr class="my-0" />
            <div class="card-body">
                <h3>{{ isset($data) ? 'Atualizar Contacto' : 'Cadastrar' }}</h3>
                <hr>
                <div class="row">

                    <div class="form-group mb-3 col-md-8">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" name="person_name" id="personname" value="{{ isset($data->person_name) ? $data->person_name : old('person_name') }}"
                            class="form-control" placeholder="Nome da pessoa">
                    </div>

                    <div class="form-group mb-3 col-md-4">
                        <div class="form-group">
                            <label for="name" class="form-label">Telefone</label>
                            <input type="text" name="person_number" id="personnumber" value="{{ isset($data->person_number) ? $data->person_number : old('person_number') }}"
                                class="form-control" placeholder="Número do telefone">
                        </div>
                    </div>

                    <div class="form-group mb-3 col-md-12">
                        <div class="form-group">
                            <label for="name" class="form-label">E-mail</label>
                            <input type="email" name="person_email" id="personemail" value="{{ isset($data->person_email) ? $data->person_email : old('person_email') }}"
                                class="form-control" placeholder="Ex:vladdysafary.co.ao">
                        </div>
                    </div>

                    <div class="form-group mb-3 col-md-8">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" name="bookup_name" id="bookupname" value="{{ isset($data->bookup_name) ? $data->bookup_name : old('bookup_name') }}"
                            class="form-control" placeholder="Nome da pessoa da reserva">
                    </div>

                    <div class="form-group mb-3 col-md-4">
                        <div class="form-group">
                            <label for="name" class="form-label">Telefone</label>
                            <input type="text" name="bookup_number" id="bookupnumber" value="{{ isset($data->bookup_number) ? $data->bookup_number : old('bookup_number') }}"
                                class="form-control" placeholder="Número do telefone">
                        </div>
                    </div>

                    <div class="form-group mb-3 col-md-12">
                        <div class="form-group">
                            <label for="name" class="form-label">E-mail</label>
                            <input type="email" name="bookup_email" id="bookupemail" value="{{ isset($data->bookup_email) ? $data->bookup_email : old('bookup_email') }}"
                                class="form-control" placeholder="Ex:vladdysafary.co.ao">
                        </div>
                    </div>

                    <div class="form-group mb-3 col-md-8">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" name="partner_name" id="partnername" value="{{ isset($data->partner_name) ? $data->partner_name : old('partner_name') }}"
                            class="form-control" placeholder="Nome do parceiro">
                    </div>

                    <div class="form-group mb-3 col-md-4">
                        <div class="form-group">
                            <label for="name" class="form-label">Telefone</label>
                            <input type="text" name="partner_number" id="partnernumber" value="{{ isset($data->partner_number) ? $data->partner_number : old('partner_number') }}"
                                class="form-control" placeholder="Número do telefone">
                        </div>
                    </div>

                    <div class="form-group mb-3 col-md-12">
                        <div class="form-group">
                            <label for="name" class="form-label">E-mail</label>
                            <input type="email" name="partner_email" id="partneremail" value="{{ isset($data->partner_email) ? $data->partner_email : old('partner_email') }}"
                                class="form-control" placeholder="Ex:vladdysafary.co.ao">
                        </div>
                    </div>

                    <div class="form-group mb-3 col-md-8">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" name="supplier_name" id="suppliername" value="{{ isset($data->supplier_name) ? $data->partner_name : old('supplier_name') }}"
                            class="form-control" placeholder="Nome do fornecedor">
                    </div>

                    <div class="form-group mb-3 col-md-4">
                        <div class="form-group">
                            <label for="name" class="form-label">Telefone</label>
                            <input type="text" name="supplier_number" id="suppliernumber" value="{{ isset($data->supplier_number) ? $data->supplier_number : old('supplier_number') }}"
                                class="form-control" placeholder="Número do telefone">
                        </div>
                    </div>

                    <div class="form-group mb-3 col-md-12">
                        <div class="form-group">
                            <label for="name" class="form-label">E-mail</label>
                            <input type="email" name="supplier_email" id="supplieremail" value="{{ isset($data->supplier_email) ? $data->supplier_email : old('supplier_email') }}"
                                class="form-control" placeholder="Ex:vladdysafary.co.ao">
                        </div>
                    </div>

                    <div class="form-group mb-3 col-md-6">
                        <div class="form-group">
                            <label for="name" class="form-label">N.º Emergência</label>
                            <input type="text" name="emergency_number" id="emergencynumber" value="{{ isset($data->human_resourcer_phone_number) ? $data->emergency_number : old('emergency_number') }}"
                                class="form-control" placeholder="Ex:+244 999 999 999">
                        </div>
                    </div>

                    <div class="form-group mb-3 col-md-6">
                        <div class="form-group">
                            <label for="name" class="form-label">N.º do RH</label>
                            <input type="text" name="human_resourcer_phone_number" id="human_resourcerphone_number" value="{{ isset($data->human_resourcer_phone_number) ? $data->human_resourcer_phone_number : old('human_resourcer_phone_number') }}"
                                class="form-control" placeholder="Ex:+244 999 999 999">
                        </div>
                    </div>

                    <div class="form-group mb-3 col-md-12">
                        <div class="form-group">
                            <label for="name" class="form-label">Endereço da Empresa</label>
                            <input type="text" name="company_address" id="companyaddress" value="{{ isset($data->company_address) ? $data->company_address : old('company_address') }}"
                                class="form-control" placeholder="Rua do Além, 123, 1º Andar 1000-001 Luanda, Angola">
                        </div>
                    </div>

                    <div class="form-group mb-3 col-md-12">
                        <div class="form-group">
                            <label for="name" class="form-label">Horário de funcionamento</label>
                            <input type="text" name="time_table" id="timetable" value="{{ isset($data->time_table) ? $data->time_table : old('time_table') }}"
                                class="form-control" placeholder="Segunda a Sexta: 0h00 - 00h00 Sábado: 00h00 - 00h00">
                        </div>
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
