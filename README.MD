# Projeto-da-Faculdade--Agendamento_Barbearia--php--

O Arquivo vai ser criado para aprendizado Institucional e Profissional, ele irá direcionar-se a um sistema de agendamento de barbearia.

# Sistema de Agendamento de Barbearia 💈

## Descrição

Projeto desenvolvido para gerenciar agendamentos de clientes em uma barbearia, permitindo registrar informações como cliente, barbeiro, serviço e data do atendimento.

O sistema é composto pelas seguintes entidades:

### Cliente

* nome: string
* telefone: int

### Barbeiro

* nome: string
* especialidade: string

### Serviço

* tipo: string
* duracao: int
* valor: float

### Agendamento

* dataHora: datetime
* status: string

### Relacionamentos

* Um Cliente pode ter vários Agendamentos (1:N)
* Um Barbeiro pode atender vários Agendamentos (1:N)
* Um Serviço pode estar presente em vários Agendamentos (1:N)

## Tecnologias Utilizadas

* PHP
* HTML
* VSCode

## Objetivo

Este projeto tem como objetivo praticar conceitos de:

* Lógica de programação
* Estrutura de sistemas
* Manipulação de dados com PHP
* Criação de interfaces simples

## Como Executar

1. Instale o PHP na máquina ou utilize o XAMPP
2. Abra a pasta do projeto no VSCode
3. Execute o comando no terminal:

php -S localhost:8000

4. Acesse no navegador:

http://localhost:8000

## Observações

* O sistema não utiliza banco de dados
* Os dados são armazenados temporariamente em memória (SESSION)
* Projeto desenvolvido para fins educacionais

## UML

![Diagrama UML](uml.png)

## Autor

Bruno Melo