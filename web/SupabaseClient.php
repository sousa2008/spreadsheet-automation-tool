<?php
    // Ponte de comunicação entre o seu painel PHP e o banco PostgreSQL
    class SupabaseClient {      //Class similar ao TS
        private string $url;
        private string $key;

        public function __construct(string $url, string $key){
            $this->url = rtrim($url, '/');      //rtrim - Tira a '/' do final, garantindo que a URL não venha com duas barra '//'
            $this->key = $key;
        }

        public function buscar(string $tabela, string $query = "select=*"){     // a query vem como select=* por padrão selecionando tudo
            $endpoint = "{$this->url}/{$tabela}?{$query}";      // endpoint igual estudado sobre REST API, se torna url/tabela?query. Estamos formando a url da aba
            $ch = curl_init($endpoint);                         // cURL (biblioteca nativa do PHP para fazer chamadas HTTP a APIs externas; identificador da conexão (CurlHandle
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);     // faz com que o retorno da API não seja devolvido na tela
            curl_setopt($ch, CURLOPT_HTTPHEADER, [              // envia os headers (tokens da api, incluindo o Bearer que vi em API REST)    
                "apikey: {$this->key}",
                "Authorization: Bearer {$this->key}"
            ]);

            $resposta = curl_exec($ch);         // Guarda a resposta do supabase
         
            if ($resposta === false){           //Indica falha real de conexão
                throw new exception(curl_error($ch));
            }
            $dados = json_decode($resposta, true);      //decodifica o JSON
            return is_array($dados) ? $dados : [];      //só devolve se o supabase devovler um array de registros correto;  //validação de erro na resposta do Postegre
        }

        public function buscarTodos(string $tabela, string $query = "select=*"): array {      
            
            // funcção estritamente feita por conta da limitação do supabase
            // como ele só mostra 1000 registros, a função puxa 1000 registros e 'concatena' com os próximos, até ter tudo 

            $todos = [];
            $offset = 0;
            $limite = 1000;

            do {
                $queryPaginada = "{$query}&limit={$limite}&offset={$offset}";
                $lote = $this->buscar($tabela, $queryPaginada);
                $todos = array_merge($todos, $lote);
                $offset += $limite;
            } while (count($lote) === $limite);     // só para se o lote não vier mais cheio, ou seja, sem mais registros no banco

            return $todos;
        }
    }
