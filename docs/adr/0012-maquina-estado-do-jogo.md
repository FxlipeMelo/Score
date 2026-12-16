Titulo: Máquina de estado do jogo.
Status: Aceito.
Decisão: O ciclo de vida do jogo será controlado por um Enum GameStatus.
Motivo: O tempo (relógio) não garante que um jogo de fato ocorreu no mundo real, precisamos de controle explícito de estado.
Consequência: Ao invés de depender do sistema, vamos depender do estado do objeto.
Alternativa: Usar o horário do sistema.