<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-primary">
                <div class="card-header text-white text-center" style="background-color: #007bff;">
                    <h4>Cadastrar Cliente</h4>
                </div>

                <div class="card-body" style="background-color: #f0f8ff;">
                    <!-- Formulário de cadastro -->
                    <form wire:submit.prevent="salvarCliente">
                        <div class="form-group">
                            <label style="color: #0056b3;">Nome</label>
                            <input type="text" wire:model="nome" class="form-control" placeholder="Digite seu nome" style="background-color: #e6f2ff;">
                        </div>

                        <div class="form-group">
                            <label style="color: #0056b3;">Endereço</label>
                            <input type="text" wire:model="endereco" class="form-control" placeholder="Digite seu endereço" style="background-color: #e6f2ff;">
                        </div>

                        <div class="form-group">
                            <label style="color: #0056b3;">Telefone</label>
                            <input type="text" wire:model="telefone" class="form-control" placeholder="Digite seu telefone" style="background-color: #e6f2ff;">
                        </div>

                        <div class="form-group">
                            <label style="color: #0056b3;">CPF</label>
                            <input type="text" wire:model="cpf" class="form-control" placeholder="Digite seu CPF" style="background-color: #e6f2ff;">
                        </div>

                        <div class="form-group">
                            <label style="color: #0056b3;">Email</label>
                            <input type="email" wire:model="email" class="form-control" placeholder="Digite seu email" style="background-color: #e6f2ff;">
                        </div>

                        <div class="form-group">
                            <label style="color: #0056b3;">Senha</label>
                            <input type="password" wire:model="senha" class="form-control" placeholder="Digite sua senha" style="background-color: #e6f2ff;">
                        </div>

                        <button type="submit" class="btn btn-success btn-block" style="background-color: #28a745; border: none;">Cadastrar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>