Titulo: Persistir dados de multiesportes.
Status: Aceito.
Decisão: Persistir dados globais que todo esporte precisa em colunas, dados que pertencem a um esporte especifico serão persistidos em uma coluna 'metrics' tipada com JSON.
Motivo: O software pode armazenar estatísticas de vários esportes com métricas diferentes, por isso foi decidido criar a coluna tipada com JSON.
Consequência: Ganho de agilidade, pois não será preciso criar novas tabelas para novos esportes, porém o custo ficou mais alto, pois a validação acontecerá na aplicação e consultas, filtros ou ranking em chaves JSON são mais complexas.
Alternativa: Herança de tabelas (Inheritance Mapping), porém sempre que um esporte novo fosse cadastrado seria preciso criar uma nova tabela, descartamos também o modelo 100% JSON, porque tem dados que são compatíveis com todos os esportes como 'homeScore' e 'awayScore'.