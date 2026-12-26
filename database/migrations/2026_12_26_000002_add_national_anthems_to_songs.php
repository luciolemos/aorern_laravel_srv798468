<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Os quatro hinos nacionais, com a letra como está nos PDFs da página de hinos da Presidência da República
 * (gov.br/planalto, Biblioteca da PR, Símbolos Nacionais). Os títulos [Parte I], [Parte II] e [Estribilho]
 * só organizam as estrofes; o texto é o da fonte. Sem áudio: entra pelo painel quando houver gravação
 * que a AORE/RN possa usar. Só acrescenta: não mexe em hinos já cadastrados com o mesmo endereço.
 */
return new class extends Migration
{
    private const SOURCE = 'https://www.gov.br/planalto/pt-br/conheca-a-presidencia/biblioteca-da-pr/simbolos-nacionais/hinos/';

    public function up(): void
    {
        $now = now();

        foreach ($this->anthems() as $sort => $anthem) {
            if (DB::table('songs')->where('slug', $anthem['slug'])->exists()) {
                continue;
            }

            DB::table('songs')->insert($anthem + [
                'group' => 'nacional',
                'sort' => ($sort + 1) * 10,
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('songs')->whereIn('slug', array_column($this->anthems(), 'slug'))->delete();
    }

    /** @return list<array<string, string>> */
    private function anthems(): array
    {
        return [
            [
                'title' => 'Hino Nacional Brasileiro',
                'slug' => 'hino-nacional-brasileiro',
                'lyrics_by' => 'Joaquim Osório Duque Estrada',
                'music_by' => 'Francisco Manoel da Silva',
                'description' => 'Símbolo nacional (Lei nº 5.700, de 1º de setembro de 1971). A letra de Osório Duque Estrada, escrita em 1909, foi oficializada pelo Decreto nº 15.671, de 6 de setembro de 1922.',
                'source' => self::SOURCE.'hino-nacional-brasileiro-1',
                'lyrics' => <<<'TXT'
[Parte I]
Ouviram do Ipiranga as margens plácidas
De um povo heróico o brado retumbante,
E o sol da liberdade, em raios fúlgidos,
Brilhou no céu da pátria nesse instante.

Se o penhor dessa igualdade
Conseguimos conquistar com braço forte,
Em teu seio, ó liberdade,
Desafia o nosso peito a própria morte!

Ó pátria amada,
Idolatrada,
Salve! Salve!

Brasil, um sonho intenso, um raio vívido
De amor e de esperança à terra desce,
Se em teu formoso céu, risonho e límpido,
A imagem do cruzeiro resplandece.

Gigante pela própria natureza,
És belo, és forte, impávido colosso,
E o teu futuro espelha essa grandeza.

Terra adorada,
Entre outras mil,
És tu, Brasil,
Ó pátria amada!
Dos filhos deste solo és mãe gentil,
Pátria amada,
Brasil!

[Parte II]
Deitado eternamente em berço esplêndido,
Ao som do mar e à luz do céu profundo,
Fulguras, ó Brasil, florão da América,
Iluminado ao sol do novo mundo!

Do que a terra mais garrida
Teus risonhos, lindos campos têm mais flores;
"Nossos bosques têm mais vida",
"Nossa vida" no teu seio "mais amores".

Ó pátria amada,
Idolatrada,
Salve! Salve!

Brasil, de amor eterno seja símbolo
O lábaro que ostentas estrelado,
E diga o verde-louro dessa flâmula
- Paz no futuro e glória no passado.

Mas, se ergues da justiça a clava forte,
Verás que um filho teu não foge à luta,
Nem teme, quem te adora, a própria morte.

Terra adorada
Entre outras mil,
És tu, Brasil,
Ó pátria amada!

Dos filhos deste solo és mãe gentil,
Pátria amada,
Brasil!
TXT,
            ],
            [
                'title' => 'Hino à Bandeira Nacional',
                'slug' => 'hino-a-bandeira-nacional',
                'lyrics_by' => 'Olavo Bilac (1865-1918)',
                'music_by' => 'Francisco Braga (1868-1945)',
                'description' => 'Apresentado pela primeira vez em 9 de novembro de 1906.',
                'source' => self::SOURCE.'hino-a-bandeira-nacional',
                'lyrics' => <<<'TXT'
Salve lindo pendão da esperança!
Salve símbolo augusto da paz!
Tua nobre presença à lembrança
A grandeza da Pátria nos traz.

[Estribilho]
Recebe o afeto que se encerra
em nosso peito juvenil,
Querido símbolo da terra,
Da amada terra do Brasil!

Em teu seio formoso retratas
Este céu de puríssimo azul,
A verdura sem par destas matas,
E o esplendor do Cruzeiro do Sul.

[Estribilho]
Recebe o afeto que se encerra
Em nosso peito juvenil,
Querido símbolo da terra,
Da amada terra do Brasil!

Contemplando o teu vulto sagrado,
Compreendemos o nosso dever,
E o Brasil por seus filhos amado,
poderoso e feliz há de ser!

[Estribilho]
Recebe o afeto que se encerra
Em nosso peito juvenil,
Querido símbolo da terra,
Da amada terra do Brasil!

Sobre a imensa Nação Brasileira,
Nos momentos de festa ou de dor,
Paira sempre sagrada bandeira
Pavilhão da justiça e do amor!

[Estribilho]
Recebe o afeto que se encerra
Em nosso peito juvenil,
Querido símbolo da terra,
Da amada terra do Brasil!
TXT,
            ],
            [
                'title' => 'Hino da Independência do Brasil',
                'slug' => 'hino-da-independencia-do-brasil',
                'lyrics_by' => 'Evaristo da Veiga',
                'music_by' => 'D. Pedro I',
                'description' => null,
                'source' => self::SOURCE.'hino-da-independencia',
                'lyrics' => <<<'TXT'
Já podeis, da Pátria filhos,
Ver contente a mãe gentil;
Já raiou a liberdade
No horizonte do Brasil.

[Estribilho]
Brava gente brasileira!
Longe vá... temor servil:
Ou ficar a pátria livre
Ou morrer pelo Brasil.

Os grilhões que nos forjava
Da perfídia astuto ardil...
Houve mão mais poderosa:
Zombou deles o Brasil.

[Estribilho]
Brava gente brasileira!
Longe vá... temor servil:
Ou ficar a pátria livre
Ou morrer pelo Brasil.

Não temais ímpias falanges,
Que apresentam face hostil;
Vossos peitos, vossos braços
São muralhas do Brasil.

[Estribilho]
Brava gente brasileira!
Longe vá... temor servil:
Ou ficar a pátria livre
Ou morrer pelo Brasil.

Parabéns, ó brasileiro,
Já, com garbo juvenil,
Do universo entre as nações
Resplandece a do Brasil.

[Estribilho]
Brava gente brasileira!
Longe vá... temor servil:
Ou ficar a pátria livre
Ou morrer pelo Brasil.
TXT,
            ],
            [
                'title' => 'Hino da Proclamação da República',
                'slug' => 'hino-da-proclamacao-da-republica',
                'lyrics_by' => 'Medeiros e Albuquerque',
                'music_by' => 'Leopoldo Augusto Miguez',
                'description' => null,
                'source' => self::SOURCE.'hino-da-proclamacao-da-republica',
                'lyrics' => <<<'TXT'
Seja um pálio de luz desdobrado,
Sob a larga amplidão destes céus.
Este canto rebel, que o passado
Vem remir dos mais torpes labéus!

Seja um hino de glória que fale
De esperanças de um novo porvir!
Com visões de triunfos embale
Quem por ele lutando surgir!

[Estribilho]
Liberdade! Liberdade!
Abre as asas sobre nós,
Das lutas na tempestade
Dá que ouçamos tua voz

Nós nem cremos que escravos outrora
Tenha havido em tão nobre País...
Hoje o rubro lampejo da aurora
Acha irmãos, não tiranos hostis.

Somos todos iguais! Ao futuro
Saberemos, unidos, levar
Nosso augusto estandarte que, puro,
Brilha, ovante, da Pátria no altar !

[Estribilho]
Liberdade! Liberdade!
Abre as asas sobre nós,
Das lutas na tempestade
Dá que ouçamos tua voz

Se é mister que de peitos valentes
Haja sangue em nosso pendão,
Sangue vivo do herói Tiradentes
Batizou neste audaz pavilhão!

Mensageiro de paz, paz queremos,
É de amor nossa força e poder,
Mas da guerra, nos transes supremos
Heis de ver-nos lutar e vencer!

[Estribilho]
Liberdade! Liberdade!
Abre as asas sobre nós,
Das lutas na tempestade
Dá que ouçamos tua voz

Do Ipiranga é preciso que o brado
Seja um grito soberbo de fé!
O Brasil já surgiu libertado,
Sobre as púrpuras régias de pé.

Eia, pois, brasileiros avante!
Verdes louros colhamos louçãos!
Seja o nosso País triunfante,
Livre terra de livres irmãos!

[Estribilho]
Liberdade! Liberdade!
Abre as asas sobre nós!
Das lutas na tempestade
Dá que ouçamos tua voz!
TXT,
            ],
        ];
    }
};
