import { __ } from '@wordpress/i18n';
import { Outlet, Link, useLocation } from 'react-router-dom';

// The plain header: Header/Free would add an "Upgrade Pro" button, and this plugin has no Pro
import Header from '../../../../bpl-tools/Admin/Header/Base';

const navigation = [
	{ name: __('Welcome', 'price-calculator'), href: '/welcome' },
	{ name: __('Settings', 'price-calculator'), href: '/settings' }
];

const Layout = (props) => {
	// The index route shows the Welcome page, so its tab is active there too
	const location = useLocation();

	return <div className='bPlDashboard'>
		<Header {...props} buttons={props.displayOurPlugins && <Link className='linkButton' to='/our-plugins'>{__('Our Plugins', 'price-calculator')}</Link>}>
			<nav className='bPlDashboardNav'>
				{navigation.map((item, index) => <Link
					key={index}
					to={item.href}
					className={`navLink ${location.pathname === item.href || ('/' === location.pathname && '/welcome' === item.href) ? 'active' : ''}`}
				>
					{item.name}
				</Link>)}
			</nav>
		</Header>

		<main className='bPlDashboardMain'>
			<Outlet />
		</main>
	</div>
}
export default Layout;
