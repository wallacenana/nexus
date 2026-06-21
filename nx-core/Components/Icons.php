<?php

namespace Nexus\Core\Components;

class Icons
{
    /**
     * @return array<string, array{label:string, class:string, svg:string}>
     */
    public static function catalog(): array
    {
        return [
            'menu' => [
                'label' => 'Menu',
                'class' => 'nx-icon--menu',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14M5 12h14M5 17h14"/></svg>',
            ],
            'search' => [
                'label' => 'Pesquisar',
                'class' => 'nx-icon--search',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="5.5"/><path d="m15 15 4 4"/></svg>',
            ],
            'overview' => [
                'label' => 'Visao geral',
                'class' => 'nx-icon--overview',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 18V7"/><path d="M5 18h14"/><path d="M8 14l3-3 3 3 4.5-5"/></svg>',
            ],
            'pages' => [
                'label' => 'Paginas',
                'class' => 'nx-icon--pages',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5h7l4.5 4.5V19A1.5 1.5 0 0 1 16 20.5H6A1.5 1.5 0 0 1 4.5 19V6A1.5 1.5 0 0 1 6 4.5Z"/><path d="M13 4.5V9h4.5"/><path d="M8 12h8"/><path d="M8 15h8"/></svg>',
            ],
            'document' => [
                'label' => 'Documento',
                'class' => 'nx-icon--document',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5h7l4 4V19A1.5 1.5 0 0 1 16.5 20.5h-9A1.5 1.5 0 0 1 6 19V6A1.5 1.5 0 0 1 7.5 4.5Z"/><path d="M14 4.5V9h4"/><path d="M8 12h8"/><path d="M8 15h6"/></svg>',
            ],
            'folder' => [
                'label' => 'Pasta',
                'class' => 'nx-icon--folder',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 7.5A2 2 0 0 1 6.5 5.5h4l2 2H18A1.5 1.5 0 0 1 19.5 9v7.5A1.5 1.5 0 0 1 18 18H6.5A2 2 0 0 1 4.5 16V7.5Z"/></svg>',
            ],
            'folder-plus' => [
                'label' => 'Criar pasta',
                'class' => 'nx-icon--folder-plus',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 7.5A2 2 0 0 1 6.5 5.5h4l2 2H18A1.5 1.5 0 0 1 19.5 9v7.5A1.5 1.5 0 0 1 18 18H6.5A2 2 0 0 1 4.5 16V7.5Z"/><path d="M12 10v5M9.5 12.5h5"/></svg>',
            ],
            'heading' => [
                'label' => 'Titulo',
                'class' => 'nx-icon--heading',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5.5v13"/><path d="M18 5.5v13"/><path d="M6 12h12"/><path d="M9 5.5v13"/><path d="M15 5.5v13"/></svg>',
            ],
            'section' => [
                'label' => 'Seção',
                'class' => 'nx-icon--section',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5.5" width="15" height="13" rx="2"/><path d="M4.5 9h15"/><path d="M9 5.5v13"/></svg>',
            ],
            'columns' => [
                'label' => 'Colunas',
                'class' => 'nx-icon--columns',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5.5" width="15" height="13" rx="2"/><path d="M12 5.5v13"/><path d="M4.5 9h15"/></svg>',
            ],
            'text' => [
                'label' => 'Texto',
                'class' => 'nx-icon--text',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14"/><path d="M5 12h10"/><path d="M5 17h14"/></svg>',
            ],
            'code' => [
                'label' => 'HTML',
                'class' => 'nx-icon--code',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 8-4 4 4 4"/><path d="m15 8 4 4-4 4"/><path d="M13 6 11 18"/></svg>',
            ],
            'image' => [
                'label' => 'Imagem',
                'class' => 'nx-icon--image',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5.5" width="15" height="13" rx="2"/><path d="M8 14.5 10.5 12l2.5 2.5 2.2-2.2 2.8 2.8"/><circle cx="10" cy="9" r="1"/></svg>',
            ],
            'background-solid' => [
                'label' => 'Fundo solido',
                'class' => 'nx-icon--background-solid',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M8 8h8v8H8z"/></svg>',
            ],
            'background-gradient' => [
                'label' => 'Degrade',
                'class' => 'nx-icon--background-gradient',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M8 16c2-6 4-6 8-8"/><path d="M8 8h3"/><path d="M13 8h3"/><path d="M8 16h3"/><path d="M13 16h3"/></svg>',
            ],
            'background-image' => [
                'label' => 'Imagem de fundo',
                'class' => 'nx-icon--background-image',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5.5" width="15" height="13" rx="2"/><path d="M8 14.5 10.5 12l2.5 2.5 2.2-2.2 2.8 2.8"/><path d="M8 8h4"/><circle cx="10" cy="9" r="1"/></svg>',
            ],
            'button' => [
                'label' => 'Botao',
                'class' => 'nx-icon--button',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="7" width="15" height="10" rx="3"/><path d="M8 12h8"/></svg>',
            ],
            'upload' => [
                'label' => 'Enviar',
                'class' => 'nx-icon--upload',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V6"/><path d="m8.5 9.5 3.5-3.5 3.5 3.5"/><path d="M5.5 14.5V18A1.5 1.5 0 0 0 7 19.5h10A1.5 1.5 0 0 0 18.5 18v-3.5"/></svg>',
            ],
            'unit-percent' => [
                'label' => 'Porcentagem',
                'class' => 'nx-icon--unit-percent',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7"/><circle cx="8" cy="8" r="1.25"/><circle cx="16" cy="16" r="1.25"/></svg>',
            ],
            'unit-px' => [
                'label' => 'Pixels',
                'class' => 'nx-icon--unit-px',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h5a3 3 0 0 1 0 6H5"/><path d="M5 14v5"/><path d="M14 9v11"/><path d="M14 14h5"/><path d="M19 9l-5 5"/></svg>',
            ],
            'unit-em' => [
                'label' => 'Em',
                'class' => 'nx-icon--unit-em',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 16V8h8"/><path d="M5 12h6"/><path d="M13 16v-5a2 2 0 0 1 2-2h4"/><path d="M13 11a3 3 0 0 1 3 3v2"/><path d="M20 16h-4"/></svg>',
            ],
            'unit-rem' => [
                'label' => 'Rem',
                'class' => 'nx-icon--unit-rem',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 16V8h5a3 3 0 0 1 0 6H5"/><path d="M10 14l4 5"/><path d="M14 9v10"/><path d="M14 14h5"/><path d="M19 9l-5 5"/></svg>',
            ],
            'unit-vw' => [
                'label' => 'VW',
                'class' => 'nx-icon--unit-vw',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h3l2 8 2-8h2l2 8 2-8h3"/><path d="M4.8 18.5h14.4"/></svg>',
            ],
            'tag-div' => [
                'label' => 'Div',
                'class' => 'nx-icon--tag-div',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M8 8h8"/><path d="M8 12h8"/><path d="M8 16h5"/></svg>',
            ],
            'tag-section' => [
                'label' => 'Section',
                'class' => 'nx-icon--tag-section',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5" width="15" height="14" rx="2"/><path d="M8 8h8"/><path d="M8 12h8"/><path d="M8 16h8"/></svg>',
            ],
            'display-block' => [
                'label' => 'Block',
                'class' => 'nx-icon--display-block',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M8 9h8"/><path d="M8 13h8"/></svg>',
            ],
            'display-flex' => [
                'label' => 'Flex',
                'class' => 'nx-icon--display-flex',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="6" width="16" height="2" rx="1"/><rect x="4" y="11" width="12" height="2" rx="1"/><rect x="4" y="16" width="8" height="2" rx="1"/></svg>',
            ],
            'display-grid' => [
                'label' => 'Grid',
                'class' => 'nx-icon--display-grid',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M5 10h14"/><path d="M5 15h14"/><path d="M10 5v14"/><path d="M15 5v14"/></svg>',
            ],
            'text-left' => [
                'label' => 'Texto a esquerda',
                'class' => 'nx-icon--text-left',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="6" width="11" height="2" rx="1"/><rect x="4" y="11" width="16" height="2" rx="1"/><rect x="4" y="16" width="8" height="2" rx="1"/></svg>',
            ],
            'text-center' => [
                'label' => 'Texto ao centro',
                'class' => 'nx-icon--text-center',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="6" width="12" height="2" rx="1"/><rect x="4" y="11" width="16" height="2" rx="1"/><rect x="8" y="16" width="8" height="2" rx="1"/></svg>',
            ],
            'text-right' => [
                'label' => 'Texto a direita',
                'class' => 'nx-icon--text-right',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="6" width="11" height="2" rx="1"/><rect x="4" y="11" width="16" height="2" rx="1"/><rect x="12" y="16" width="8" height="2" rx="1"/></svg>',
            ],
            'text-justify' => [
                'label' => 'Texto justificado',
                'class' => 'nx-icon--text-justify',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="6" width="16" height="2" rx="1"/><rect x="4" y="11" width="16" height="2" rx="1"/><rect x="4" y="16" width="16" height="2" rx="1"/></svg>',
            ],
            'paragraph' => [
                'label' => 'Paragrafo',
                'class' => 'nx-icon--paragraph',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 6.5h6a3.5 3.5 0 0 1 0 7H10"/><path d="M10 6.5v11"/><path d="M14 6.5v11"/></svg>',
            ],
            'bold' => [
                'label' => 'Negrito',
                'class' => 'nx-icon--bold',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.5 5.5h5a3 3 0 0 1 0 6h-5z"/><path d="M7.5 11.5h5.8a3.2 3.2 0 0 1 0 6.4H7.5z"/></svg>',
            ],
            'italic' => [
                'label' => 'Italico',
                'class' => 'nx-icon--italic',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 5.5h6"/><path d="M8 18.5h6"/><path d="M14.5 5.5 10 18.5"/></svg>',
            ],
            'underline' => [
                'label' => 'Sublinhado',
                'class' => 'nx-icon--underline',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5.5v6a5 5 0 0 0 10 0v-6"/><path d="M6 18.5h12"/><path d="M8 5.5v5.5a4 4 0 0 0 8 0V5.5"/></svg>',
            ],
            'link' => [
                'label' => 'Link',
                'class' => 'nx-icon--link',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 12a3.5 3.5 0 0 1 0-5l1.5-1.5a3.5 3.5 0 0 1 5 5L14.8 12"/><path d="M15 12a3.5 3.5 0 0 1 0 5L13.5 18.5a3.5 3.5 0 0 1-5-5L9.2 12"/><path d="M10.5 12h3"/></svg>',
            ],
            'grid-auto' => [
                'label' => 'Grid auto',
                'class' => 'nx-icon--grid-auto',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5" width="15" height="14" rx="2"/><path d="M9 5v14"/><path d="M15 5v14"/></svg>',
            ],
            'grid-2' => [
                'label' => 'Grid 2',
                'class' => 'nx-icon--grid-2',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5" width="15" height="14" rx="2"/><path d="M12 5v14"/></svg>',
            ],
            'grid-3' => [
                'label' => 'Grid 3',
                'class' => 'nx-icon--grid-3',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5" width="15" height="14" rx="2"/><path d="M9.5 5v14"/><path d="M14.5 5v14"/></svg>',
            ],
            'grid-4' => [
                'label' => 'Grid 4',
                'class' => 'nx-icon--grid-4',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5" width="15" height="14" rx="2"/><path d="M8.25 5v14"/><path d="M12 5v14"/><path d="M15.75 5v14"/><path d="M4.5 12h15"/></svg>',
            ],
            'justify-start' => [
                'label' => 'Justificar inicio',
                'class' => 'nx-icon--justify-start',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="6" width="10" height="2" rx="1"/><rect x="4" y="11" width="14" height="2" rx="1"/><rect x="4" y="16" width="8" height="2" rx="1"/></svg>',
            ],
            'justify-center' => [
                'label' => 'Justificar centro',
                'class' => 'nx-icon--justify-center',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="7" y="6" width="10" height="2" rx="1"/><rect x="5" y="11" width="14" height="2" rx="1"/><rect x="8" y="16" width="8" height="2" rx="1"/></svg>',
            ],
            'justify-end' => [
                'label' => 'Justificar fim',
                'class' => 'nx-icon--justify-end',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="10" y="6" width="10" height="2" rx="1"/><rect x="6" y="11" width="14" height="2" rx="1"/><rect x="12" y="16" width="8" height="2" rx="1"/></svg>',
            ],
            'justify-between' => [
                'label' => 'Justificar entre',
                'class' => 'nx-icon--justify-between',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="6" width="5" height="2" rx="1"/><rect x="4" y="11" width="16" height="2" rx="1"/><rect x="15" y="16" width="5" height="2" rx="1"/></svg>',
            ],
            'justify-around' => [
                'label' => 'Justificar ao redor',
                'class' => 'nx-icon--justify-around',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="6" width="4" height="2" rx="1"/><rect x="7" y="11" width="10" height="2" rx="1"/><rect x="15" y="16" width="4" height="2" rx="1"/></svg>',
            ],
            'justify-evenly' => [
                'label' => 'Justificar uniforme',
                'class' => 'nx-icon--justify-evenly',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="6" width="4" height="2" rx="1"/><rect x="10" y="11" width="4" height="2" rx="1"/><rect x="15" y="16" width="4" height="2" rx="1"/></svg>',
            ],
            'align-stretch' => [
                'label' => 'Alinhar esticar',
                'class' => 'nx-icon--align-stretch',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M8 12h8"/></svg>',
            ],
            'align-start' => [
                'label' => 'Alinhar inicio',
                'class' => 'nx-icon--align-start',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="5" width="2" height="14" rx="1"/><rect x="9" y="5" width="10" height="2" rx="1"/><rect x="9" y="9" width="7" height="2" rx="1"/></svg>',
            ],
            'align-center' => [
                'label' => 'Alinhar centro',
                'class' => 'nx-icon--align-center',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="2" height="2" rx="1"/><rect x="9" y="5" width="10" height="2" rx="1"/><rect x="9" y="11" width="8" height="2" rx="1"/><rect x="9" y="17" width="6" height="2" rx="1"/></svg>',
            ],
            'align-end' => [
                'label' => 'Alinhar fim',
                'class' => 'nx-icon--align-end',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="17" y="5" width="2" height="14" rx="1"/><rect x="5" y="5" width="10" height="2" rx="1"/><rect x="8" y="9" width="7" height="2" rx="1"/></svg>',
            ],
            'align-baseline' => [
                'label' => 'Alinhar base',
                'class' => 'nx-icon--align-baseline',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="7" width="3" height="10" rx="1"/><rect x="10" y="10" width="3" height="7" rx="1"/><rect x="15" y="12" width="3" height="5" rx="1"/><rect x="4" y="18" width="16" height="1.5" rx="1"/></svg>',
            ],
            'left' => [
                'label' => 'Esquerda',
                'class' => 'nx-icon--left',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 7.5-4.5 4.5 4.5 4.5"/></svg>',
            ],
            'right' => [
                'label' => 'Direita',
                'class' => 'nx-icon--right',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m10 7.5 4.5 4.5-4.5 4.5"/></svg>',
            ],
            'up' => [
                'label' => 'Acima',
                'class' => 'nx-icon--up',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6.8 14.2 5.2-5.2 5.2 5.2"/></svg>',
            ],
            'down' => [
                'label' => 'Abaixo',
                'class' => 'nx-icon--down',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6.8 9.8 5.2 5.2 5.2-5.2"/></svg>',
            ],
            'widget' => [
                'label' => 'Widget',
                'class' => 'nx-icon--widget',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="4.5" width="6.5" height="6.5" rx="1.5"/><rect x="13" y="4.5" width="6.5" height="6.5" rx="1.5"/><rect x="4.5" y="13" width="6.5" height="6.5" rx="1.5"/><rect x="13" y="13" width="6.5" height="6.5" rx="1.5"/></svg>',
            ],
            'structure' => [
                'label' => 'Estrutura',
                'class' => 'nx-icon--structure',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5.5v4M12 9.5H6.5A1.5 1.5 0 0 0 5 11v2A1.5 1.5 0 0 0 6.5 14.5H12"/><path d="M12 9.5h5.5A1.5 1.5 0 0 1 19 11v2a1.5 1.5 0 0 1-1.5 1.5H12"/><path d="M12 14.5v4"/><path d="M9 19h6"/></svg>',
            ],
            'container' => [
                'label' => 'Container',
                'class' => 'nx-icon--container',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5" width="15" height="14" rx="2"/><path d="M8 9h8"/><path d="M8 13h5"/></svg>',
            ],
            'spacer' => [
                'label' => 'Espaco',
                'class' => 'nx-icon--spacer',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v16"/><path d="M8.5 8.5 12 5l3.5 3.5M8.5 15.5 12 19l3.5-3.5"/></svg>',
            ],
            'chevron-up' => [
                'label' => 'Mover acima',
                'class' => 'nx-icon--chevron-up',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>',
            ],
            'chevron-down' => [
                'label' => 'Mover abaixo',
                'class' => 'nx-icon--chevron-down',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>',
            ],
            'posts' => [
                'label' => 'Posts',
                'class' => 'nx-icon--posts',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5.5h14v13H5z"/><path d="M8 8h8"/><path d="M8 11h8"/><path d="M8 14h6"/></svg>',
            ],
            'templates' => [
                'label' => 'Modelos',
                'class' => 'nx-icon--templates',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5h6v6H5z"/><path d="M13 5h6v6h-6z"/><path d="M5 13h6v6H5z"/><path d="M13 13h6v6h-6z"/></svg>',
            ],
            'plugins' => [
                'label' => 'Plugins',
                'class' => 'nx-icon--plugins',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4v4m6-4v4"/><path d="M8 8h8v3a4 4 0 0 1-8 0V8Z"/><path d="M12 15v5"/></svg>',
            ],
            'settings' => [
                'label' => 'Configuracoes',
                'class' => 'nx-icon--settings',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11.5 3.5h1l.5 2.1a7.8 7.8 0 0 1 1.7.7l1.8-1.1.7.7-1.1 1.8c.3.5.5 1.1.7 1.7l2.1.5v1l-2.1.5c-.2.6-.4 1.2-.7 1.7l1.1 1.8-.7.7-1.8-1.1c-.5.3-1.1.5-1.7.7l-.5 2.1h-1l-.5-2.1a7.8 7.8 0 0 1-1.7-.7l-1.8 1.1-.7-.7 1.1-1.8c-.3-.5-.5-1.1-.7-1.7l-2.1-.5v-1l2.1-.5c.2-.6.4-1.2.7-1.7L6.8 6.9l.7-.7 1.8 1.1c.5-.3 1.1-.5 1.7-.7l.5-2.1Z"/><circle cx="12" cy="12" r="2.7"/></svg>',
            ],
            'dots' => [
                'label' => 'Configuracoes do item',
                'class' => 'nx-icon--dots',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="18" cy="12" r="1.5"/></svg>',
            ],
            'arrow' => [
                'label' => 'Seta',
                'class' => 'nx-icon--arrow',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>',
            ],
            'external-link' => [
                'label' => 'Abrir em nova aba',
                'class' => 'nx-icon--external-link',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 5.5h4.5V10"/><path d="M10.5 13.5 18.5 5.5"/><path d="M18 13v4.5A1.5 1.5 0 0 1 16.5 19h-10A1.5 1.5 0 0 1 5 17.5v-10A1.5 1.5 0 0 1 6.5 6h4.5"/></svg>',
            ],
            'save' => [
                'label' => 'Salvar',
                'class' => 'nx-icon--save',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5h10l3.5 3.5V19A1.5 1.5 0 0 1 18 20.5H6A1.5 1.5 0 0 1 4.5 19V6A1.5 1.5 0 0 1 6 4.5Z"/><path d="M8 4.5V10h7V4.5"/><path d="M8 14.5h8"/></svg>',
            ],
            'plus' => [
                'label' => 'Adicionar',
                'class' => 'nx-icon--plus',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>',
            ],
            'edit' => [
                'label' => 'Editar',
                'class' => 'nx-icon--edit',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 15.8V19h3.2L18.8 8.4l-3.2-3.2L5 15.8Z"/><path d="M13.8 6.4 17.6 10.2"/></svg>',
            ],
            'duplicate' => [
                'label' => 'Duplicar',
                'class' => 'nx-icon--duplicate',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 7.5V6a1.5 1.5 0 0 1 1.5-1.5H18A1.5 1.5 0 0 1 19.5 6v8.5A1.5 1.5 0 0 1 18 16H16"/><path d="M6 8.5h8A1.5 1.5 0 0 1 15.5 10v8A1.5 1.5 0 0 1 14 19.5H6A1.5 1.5 0 0 1 4.5 18v-8A1.5 1.5 0 0 1 6 8.5Z"/><path d="M9.5 12h3M11 10.5v3"/></svg>',
            ],
            'back' => [
                'label' => 'Voltar',
                'class' => 'nx-icon--back',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 6 5 12l6 6"/><path d="M5 12h14"/></svg>',
            ],
            'close' => [
                'label' => 'Fechar',
                'class' => 'nx-icon--close',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 6.5 17.5 17.5"/><path d="M17.5 6.5 6.5 17.5"/></svg>',
            ],
            'trash' => [
                'label' => 'Remover',
                'class' => 'nx-icon--trash',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4.5h6"/><path d="M5.5 7h13"/><path d="M8.5 7l.7 11h5.6l.7-11"/><path d="M10 10v5M14 10v5"/><path d="M9 4.5 9.7 5.8h4.6L15 4.5"/></svg>',
            ],
            'sun' => [
                'label' => 'Tema claro',
                'class' => 'nx-icon--sun',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3.6"/><path d="M12 3.5V5.4M12 18.6v2M4.6 12H6.5M17.5 12h1.9M6.2 6.2l1.3 1.3M16.5 16.5l1.3 1.3M17.8 6.2l-1.3 1.3M7.5 16.5l-1.3 1.3"/></svg>',
            ],
            'moon' => [
                'label' => 'Tema escuro',
                'class' => 'nx-icon--moon',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 3.5a8.5 8.5 0 1 0 4.5 14.9A9 9 0 0 1 16 3.5Z"/></svg>',
            ],
            'desktop' => [
                'label' => 'Desktop',
                'class' => 'nx-icon--desktop',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5.5" width="15" height="10" rx="1.8"/><path d="M8 19h8"/><path d="M10.5 15.5v3M13.5 15.5v3"/></svg>',
            ],
            'desktop-outline' => [
                'label' => 'Desktop',
                'class' => 'nx-icon--desktop-outline',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="10.5" rx="2.2"/><path d="M8 19h8"/><path d="M11 15.5v3M13 15.5v3"/></svg>',
            ],
            'notebook' => [
                'label' => 'Notebook',
                'class' => 'nx-icon--notebook',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="5.5" width="14" height="9" rx="1.8"/><path d="M8 18.5h8"/><path d="M9.5 14.5v4M14.5 14.5v4"/></svg>',
            ],
            'notebook-outline' => [
                'label' => 'Notebook',
                'class' => 'nx-icon--notebook-outline',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5" width="15" height="9.5" rx="2.1"/><path d="M7.5 18.5h9"/><path d="M9.5 14.5v4M14.5 14.5v4"/></svg>',
            ],
            'tablet' => [
                'label' => 'Tablet',
                'class' => 'nx-icon--tablet',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="7" y="4.5" width="10" height="15" rx="2"/><circle cx="12" cy="17.5" r="0.8"/></svg>',
            ],
            'tablet-outline' => [
                'label' => 'Tablet',
                'class' => 'nx-icon--tablet-outline',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6.5" y="4" width="11" height="15.5" rx="2.4"/><circle cx="12" cy="17.7" r="0.8"/></svg>',
            ],
            'mobile' => [
                'label' => 'Mobile',
                'class' => 'nx-icon--mobile',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="8" y="3.5" width="8" height="17" rx="2"/><circle cx="12" cy="17.5" r="0.8"/></svg>',
            ],
            'mobile-outline' => [
                'label' => 'Mobile',
                'class' => 'nx-icon--mobile-outline',
                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="7.5" y="3" width="9" height="18" rx="2.4"/><circle cx="12" cy="17.8" r="0.8"/></svg>',
            ],
        ];
    }

    public static function get(string $name): ?array
    {
        $catalog = self::catalog();

        return $catalog[$name] ?? null;
    }

    public static function stylesheet(): string
    {
        static $stylesheet = null;
        if (is_string($stylesheet)) {
            return $stylesheet;
        }

        $rules = [
            '.nx, .nx-icon { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 auto; line-height: 1; vertical-align: middle; width: 1em; height: 1em; color: inherit; }',
            '.nx::before, .nx-icon::before { content: ""; display: block; width: 1em; height: 1em; background-color: currentColor; -webkit-mask-repeat: no-repeat; -webkit-mask-position: center; -webkit-mask-size: contain; mask-repeat: no-repeat; mask-position: center; mask-size: contain; }',
        ];

        foreach (self::catalog() as $name => $icon) {
            $svg = (string) ($icon['svg'] ?? '');
            if ($svg === '') {
                continue;
            }

            $class = preg_replace('/[^a-z0-9_-]+/i', '-', $name);
            if ($class === '') {
                continue;
            }

            $themeSvg = preg_replace(
                '/<svg\b([^>]*)>/i',
                '<svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"$1>',
                $svg,
                1
            );

            if (!is_string($themeSvg) || $themeSvg === '') {
                continue;
            }

            $dataUri = 'data:image/svg+xml,' . rawurlencode($themeSvg);
            $rules[] = '.nx.nx-' . $class . '::before, .nx-icon.nx-icon--' . $class . '::before { -webkit-mask-image: url("' . $dataUri . '"); mask-image: url("' . $dataUri . '"); }';
        }

        $stylesheet = implode("\n", $rules);

        return $stylesheet;
    }

    public static function className(string $name): string
    {
        return 'nx nx-' . preg_replace('/[^a-z0-9_-]+/i', '-', $name);
    }

    public static function markup(string $name, string $extraClass = ''): string
    {
        $classes = trim(self::className($name) . ' ' . $extraClass);

        return '<span class="' . e($classes) . '" aria-hidden="true"></span>';
    }
}
