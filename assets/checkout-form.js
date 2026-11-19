(function () {
    let BLPACZKA_el = window.React;
    let BLPACZKA_data = window.wp.data;
    let BLPACZKA_blocks = window.wp.blocks;
    const { ExperimentalOrderMeta: BLPACZKA_OrderMeta } = wc.blocksCheckout;
    const { subscribe, select } = wp.data;
    let BLPACZKA_inputParams = {
        "name": "extended-checkout/blpaczka-point-selector",
        "parent": ["woocommerce/checkout-contact-information-block"],
        "attributes": {
            "lock": {"type": "object", "default": {"remove": true, "move": true}},
            "text": {
                "type": "string",
                "source": "html",
                "selector": ".wp-block-woocommerce-checkout-newsletter-subscription",
                "default": ""
            }
        }
    };

    function BLPACZKA_renderPointSelector(props) {
        const {
            handleLockerChange: handleChange,
            blpaczkaPoint: point,
            handleContextChange,
            blpaczkaPointContext: pointContext
        } = props;

        const [selectedPoint, setSelectedPoint] = (0, BLPACZKA_el.useState)(null);

        (0, BLPACZKA_el.useEffect)(() => {
            setSelectedPoint(point);
        }, [point]);

        return (0, BLPACZKA_el.createElement)(
            "div",
            {
                className: "blpaczka-delivery-point-wrap"
            },

            (0, BLPACZKA_el.createElement)("input", {
                id: "blpaczka-point",
                type: "text",
                value: point || "",
                hidden: true,
                onChange: e => {
                    handleChange(e);
                }
            }),

            (0, BLPACZKA_el.createElement)("input", {
                id: "blpaczka-point-context",
                type: "text",
                value: pointContext || "",
                hidden: true,
                onChange: e => {
                    handleContextChange(e);
                }
            })
        );
    }

    window.wp.blockEditor;
    const {registerCheckoutBlock: registerBlock} = wc.blocksCheckout, {name: blockName} = BLPACZKA_inputParams;
    !!(0, BLPACZKA_data.select)("core/editor") && (0, BLPACZKA_blocks.registerBlockType)(blockName, {}),
        registerBlock({
            metadata: BLPACZKA_inputParams, component: props => {
                let {checkoutExtensionData: extData} = props;
                const [selectedPoint, setSelectedPoint] = (0, BLPACZKA_el.useState)(null), [pointInput, setPointInput] = (0, BLPACZKA_el.useState)(""), [contextInput, setContextInput] = (0, BLPACZKA_el.useState)(""), {setExtensionData: setExtData} = extData;
                return (0, BLPACZKA_el.useEffect)((() => {
                    setExtData("blpaczka", "blpaczka-point", pointInput);
                    setExtData("blpaczka", "blpaczka-point-context", contextInput);
                }), [setExtData, pointInput, contextInput]), (0, BLPACZKA_el.createElement)(BLPACZKA_el.Fragment, null, (0, BLPACZKA_el.createElement)(BLPACZKA_OrderMeta, null, (0, BLPACZKA_el.createElement)(BLPACZKA_renderPointSelector, {
                    blpaczkaPoint: pointInput,
                    blpaczkaPointContext: contextInput,
                    handleContextChange: e => {
                        setContextInput(e.target.value);
                    },
                    handleLockerChange: e => {
                        const value = e.target.value;
                        setSelectedPoint(e.target.value), setPointInput(e.target.value);
                    }
                })));
            }
        });
})();

