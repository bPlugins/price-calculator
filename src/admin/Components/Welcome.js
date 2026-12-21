// The Welcome page from the bpl-tools parts, without Welcome/Free's "Upgrade to Pro" link: this plugin has no Pro
import '../../../../bpl-tools/Admin/Welcome/style.scss';

import OverviewBase from '../../../../bpl-tools/Admin/Welcome/Overview/Base';
import GettingStarted from '../../../../bpl-tools/Admin/Welcome/GettingStarted';
import Changelog from '../../../../bpl-tools/Admin/Welcome/Changelog';
import Info from '../../../../bpl-tools/Admin/Welcome/Info';

const Welcome = (props) => {
	const { gettingStarted, pages, changelogsLimit } = props;
	const hasTabs = gettingStarted?.tabs?.length > 0;

	return <div className='bPlDashboardWelcome'>
		<div className={`heroRow ${hasTabs ? '' : 'singleCol'}`}>
			<OverviewBase {...props} />

			{hasTabs && <GettingStarted {...gettingStarted} pages={pages} />}
		</div>

		<div className='contentRow'>
			<Changelog {...props} limit={changelogsLimit} />

			<Info {...props} />
		</div>
	</div>;
};
export default Welcome;
