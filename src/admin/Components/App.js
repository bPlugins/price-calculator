import { HashRouter as Router, Routes, Route, Navigate } from 'react-router-dom';

// The list of plugins is bundled, so this page requests nothing from WordPress.org (WordPress.org guidelines 7 and 9)
import OurPlugins from '../../../../bpl-tools/Admin/OurPlugins';
import Settings from '../../../../bpl-tools/Admin/Settings';

import Layout from './Layout';
import Welcome from './Welcome';
import GoogleFontsSetting from './GoogleFontsSetting';
import { settingsInfo, welcomeInfo } from '../utils/data';

const App = (props) => {
	const { adminUrl } = props;

	return <Router>
		<Routes>
			<Route path='/' element={<Layout {...props} />}>
				<Route index element={<Welcome {...props} {...welcomeInfo(adminUrl)} />} />

				<Route path='welcome' element={<Welcome {...props} {...welcomeInfo(adminUrl)} />} />

				<Route path='settings' element={<Settings {...props} {...settingsInfo}>
					<GoogleFontsSetting {...props} />
				</Settings>} />

				<Route path='our-plugins' element={<OurPlugins {...props} />} />

				<Route path='*' element={<Navigate to='/welcome' replace />} />
			</Route>
		</Routes>
	</Router>
}
export default App;
