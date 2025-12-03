<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_auth('../auth/login.php');

$sql_usuarios = "SELECT id_usuario, nome FROM usuario ORDER BY nome";
$result_usuarios = $conn->query($sql_usuarios);
$csrfToken = csrf_token();
?>



<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta para Aluno - NUMAPE</title>
    <link rel="stylesheet" href="../assets/css/cadastro_aluno.css">
</head>

<body>
    <div class="form_box cadastro_aluno">
        <div class="header_bar">CRIAR CONTA PARA ALUNO</div>

        <div class="form_content">
            <h2 class="secao_titulo">DADOS</h2>

            <form action="actions/processa_aluno.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                <div class="form_grid">
                    <!-- Coluna 1 -->
                    <div class="form_column">
                        <div class="form_group">
                            <label>Usuário Vinculado</label>
                            <select name="usuario_id_usuario" required>
                                <option value="">Selecione</option>
                                <?php while ($usuario = $result_usuarios->fetch_assoc()) { ?>
                                    <option value="<?php echo (int) $usuario['id_usuario']; ?>">
                                        <?php echo htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form_group">
                            <label>R.A. do Aluno</label>
                            <input type="text" name="ra_aluno" required>
                        </div>

                        <div class="form_group">
                            <label>Sexo</label>
                            <select name="sexo" required>
                                <option value="">Selecione</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Feminino">Feminino</option>
                            </select>
                        </div>

                        <div class="form_group">
                            <label>Data de Nascimento</label>
                            <input type="date" name="dt_nasc" required>
                        </div>

                        <div class="form_group">
                            <label>Nome Mãe</label>
                            <input type="text" name="nome_mae" required>
                        </div>

                        <div class="form_group">
                            <label>CPF Mãe</label>
                            <input type="text" name="cpf_mae" maxlength="14" placeholder="000.000.000-00">
                        </div>

                        <div class="form_group">
                            <label>Nome Pai</label>
                            <input type="text" name="nome_pai">
                        </div>

                        <div class="form_group">
                            <label>CPF Pai</label>
                            <input type="text" name="cpf_pai" maxlength="14" placeholder="000.000.000-00">
                        </div>
                    </div>

                    <!-- Coluna 2 -->
                    <div class="form_column">
                        <div class="form_group">
                            <label>Cidade Nascimento</label>
                            <input type="text" name="cidade_nasc" required>
                        </div>

                        <div class="form_group">
                            <label>UF Nascimento</label>
                            <select name="uf_nasc">
                                <option value="">Selecione</option>
                                <option value="AC">Acre</option>
                                <option value="AL">Alagoas</option>
                                <option value="AP">Amapá</option>
                                <option value="AM">Amazonas</option>
                                <option value="BA">Bahia</option>
                                <option value="CE">Ceará</option>
                                <option value="DF">Distrito Federal</option>
                                <option value="ES">Espírito Santo</option>
                                <option value="GO">Goiás</option>
                                <option value="MA">Maranhão</option>
                                <option value="MT">Mato Grosso</option>
                                <option value="MS">Mato Grosso do Sul</option>
                                <option value="MG">Minas Gerais</option>
                                <option value="PA">Pará</option>
                                <option value="PB">Paraíba</option>
                                <option value="PR">Paraná</option>
                                <option value="PE">Pernambuco</option>
                                <option value="PI">Piauí</option>
                                <option value="RJ">Rio de Janeiro</option>
                                <option value="RN">Rio Grande do Norte</option>
                                <option value="RS">Rio Grande do Sul</option>
                                <option value="RO">Rondônia</option>
                                <option value="RR">Roraima</option>
                                <option value="SC">Santa Catarina</option>
                                <option value="SP">São Paulo</option>
                                <option value="SE">Sergipe</option>
                                <option value="TO">Tocantins</option>
                            </select>
                        </div>

                        <div class="form_group">
                            <label>Itinerância</label>
                            <select name="itinerancia">
                                <option value="0">Não</option>
                                <option value="1">Sim</option>
                            </select>
                        </div>

                        <div class="form_group">
                            <label>Sala Recursos</label>
                            <select name="sala_recursos">
                                <option value="0">Não</option>
                                <option value="1">Sim</option>
                            </select>
                        </div>

                        <div class="form_group">
                            <label>Ativo NUMAPE</label>
                            <select name="ativo_numapo">
                                <option value="1" selected>Sim</option>
                                <option value="0">Não</option>
                            </select>
                        </div>
                    </div>

                    <!-- Coluna 3 -->
                    <div class="form_column">
                        <div class="form_group">
                            <label>Observações</label>
                            <textarea name="observacoes"></textarea>
                        </div>

                        <div class="foto_box">
                            <label>FOTO</label>
                            <input type="file" name="foto" accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="form_actions">
                    <a href="../index.php" class="btn btn_voltar">Voltar</a>
                    <button type="submit" class="btn btn_criar">Criar</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>