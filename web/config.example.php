<?php
$supabaseUrl = getenv('SUPABASE_URL') ?: 'URL_DO_SUPABASE';     //getenv busca primeiro as variáveis de ambiente do sistema operacional/servidor
$supabaseKey = getenv('SUPABASE_KEY') ?: 'CHAVE_DO_SUPABASE';   //elvis operator faz um if; se não acha na propriedade, usa a variavel que esta declarada aqui
$senhaPainel = getenv('PAINEL_SENHA') ?: 'SENHA_DO_PAINEL';