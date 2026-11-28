(function () {
    const { registerBlockType } = wp.blocks;
    const { InnerBlocks, RichText, useBlockProps } = wp.blockEditor;
    const { createElement } = wp.element;
    const { __ } = wp.i18n;

    registerBlockType('awesome-calendar-events/registration', {
        icon: 'tickets-alt',
        edit: () => createElement(
            'div',
            useBlockProps(),
            createElement(InnerBlocks, {
                template: [
                    ['core/buttons', {}, [
                        ['awesome-calendar-events/register']
                    ]]
                ],
                templateLock: 'all'
            })
        ),
        save: () => createElement(InnerBlocks.Content)
    });

    registerBlockType('awesome-calendar-events/register', {
        icon: 'tickets-alt',
        edit: function ({ attributes, setAttributes }) {
            const blockProps = useBlockProps({ className: 'wp-block-button' });
            const defaultLabel = __('Register', 'awesome-calendar-events');

            return createElement(
                'div',
                blockProps,
                createElement(RichText, {
                    tagName: 'span',
                    className: 'wp-block-button__link wp-element-button',
                    'aria-label': __('Button text', 'awesome-calendar-events'),
                    identifier: 'text',
                    value: attributes.text ?? defaultLabel,
                    placeholder: defaultLabel,
                    allowedFormats: [],
                    disableLineBreaks: true,
                    onChange: (text) => setAttributes({ text })
                })
            );
        },
        save: () => null
    });
})();
