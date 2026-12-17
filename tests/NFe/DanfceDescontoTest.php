<?php

namespace NFePHP\DA\Tests\NFe;

use NFePHP\DA\NFe\Danfce;
use PHPUnit\Framework\TestCase;
use Smalot\PdfParser\Parser;

class DanfceDescontoTest extends TestCase
{
    public function test_imprime_desconto_do_item_com_sinal_negativo_e_duas_casas(): void
    {
        $pdf = (new Danfce($this->xmlComDesconto('10.00')))->render();
        $texto = (new Parser())->parseContent($pdf)->getText();

        $this->assertStringContainsString('-10,00', $texto);
        $this->assertSame(2, substr_count($texto, 'Desconto'));
    }

    public function test_nao_imprime_linha_de_desconto_do_item_quando_valor_e_zero(): void
    {
        $pdf = (new Danfce($this->xmlComDesconto('0.00')))->render();
        $texto = (new Parser())->parseContent($pdf)->getText();

        $this->assertStringNotContainsString('-0,00', $texto);
        $this->assertSame(1, substr_count($texto, 'Desconto'));
    }

    private function xmlComDesconto(string $valor): string
    {
        $xml = file_get_contents(TEST_FIXTURES . 'xml/nfe.xml');
        $xml = str_replace('<mod>55</mod>', '<mod>65</mod>', $xml);

        return str_replace(
            '<vProd>3780.00</vProd>',
            '<vProd>3780.00</vProd><vDesc>' . $valor . '</vDesc>',
            $xml
        );
    }
}
