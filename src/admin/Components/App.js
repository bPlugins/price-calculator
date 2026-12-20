// The plugin has only a Settings page, so no router: the free header variant would add an "Upgrade Pro"
// button, and there is no Pro, so the plain header is used.
import Header from '../../../../bpl-tools/Admin/Header/Base';
import Settings from '../../../../bpl-tools/Admin/Settings';

import GoogleFontsSetting from './GoogleFontsSetting';
import { settingsInfo } from '../utils/data';

const App = (props) => <div className='bPlDashboard'>
	<Header {...props} />

	<main className='bPlDashboardMain'>
		<Settings {...props} {...settingsInfo}>
			<GoogleFontsSetting {...props} />
		</Settings>
	</main>
</div>;
export default App;
