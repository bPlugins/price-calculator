import { registerBlockType } from '@wordpress/blocks';

import { setGoogleFonts } from '../../bpl-tools/utils/googleFonts';

import metadata from './block.json';
import Edit from './Components/Backend/Edit';
import './editor.scss';
import { priceCalculatorIcon } from './utils/icons';
import { getGoogleFonts } from './utils/googleFonts';

// No Google Fonts request (and a note instead of the "Load Google Font" toggle) until an administrator turned them on
setGoogleFonts(getGoogleFonts());

registerBlockType(metadata, {
	icon: priceCalculatorIcon,

	// Build in Functions
	edit: Edit,

	save: () => null
});
