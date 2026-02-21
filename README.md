# Lab - Portal de Chamados de TI

Lab de segurança ofensiva com foco em vulnerabilidades web e de rede. Desenvolvido para fins educacionais em ambientes controlados.

## Sobre

O lab simula o portal interno de suporte de uma empresa fictícia chamada TechCorp. O objetivo é explorar uma cadeia de vulnerabilidades até obter acesso ao sistema e escalar privilégios.

## Tecnologias

- PHP / Apache
- Docker
- Telnet (inetutils 2.7)
- xinetd

## Como rodar

Pré-requisitos: Docker e Docker Compose instalados.

```bash
docker compose up --build
```

O lab estará disponível em `http://localhost`. Para acessar de outras máquinas na mesma rede, descubra seu IP local com `ip a` e compartilhe com os participantes.

## Portas

| Porta | Serviço |
|-------|---------|
| 80    | Portal Web (HTTP) |
| 23    | Telnet  |

## Caminho de exploração

O lab possui um caminho intencional de exploração. Algumas dicas para começar:

1. Explore o portal web e todas as suas páginas
2. Tente enumerar arquivos e diretórios com ferramentas de fuzzing
3. Fique atento a funcionalidades que carregam recursos do servidor
4. Serviços de rede também fazem parte do escopo

## Aviso

Este lab contém vulnerabilidades intencionais. Execute somente em ambientes isolados e controlados. Não exponha para a internet.
