const { Document, Packer, Paragraph, TextRun, Table, TableRow, TableCell,
	HeadingLevel, BorderStyle, WidthType, AlignmentType, LevelFormat,
	ShadingType, Header, Footer, PageNumber } = require('docx');
const fs = require('fs');
const path = require('path');

const outFile = path.join(__dirname, 'Streamapac_SPV_COA_Chart_Package_User_Manual.docx');
const outFileAlt = path.join(__dirname, 'Streamapac_SPV_COA_Chart_Package_User_Manual_SIMPLE.docx');

const thin = { style: BorderStyle.SINGLE, size: 8, color: 'CCCCCC' };
const borders = { top: thin, bottom: thin, left: thin, right: thin };

function p(text, opts = {}) {
	const { bold, italics, size = 22, color, font = 'Calibri' } = opts;
	return new Paragraph({
		spacing: { after: 120, line: 276 },
		children: [new TextRun({ text, bold, italics, size, color, font })],
	});
}

function h1(text) {
	return new Paragraph({
		heading: HeadingLevel.HEADING_1,
		spacing: { before: 280, after: 140 },
		children: [new TextRun({ text, bold: true, size: 28, font: 'Calibri', color: '1F4E79' })],
	});
}

function bullet(text) {
	return new Paragraph({
		numbering: { reference: 'bullets', level: 0 },
		spacing: { after: 80, line: 276 },
		children: [new TextRun({ text, size: 22, font: 'Calibri' })],
	});
}

function step(text) {
	return new Paragraph({
		numbering: { reference: 'steps', level: 0 },
		spacing: { after: 120, line: 276 },
		children: [new TextRun({ text, size: 22, font: 'Calibri' })],
	});
}

function warn(text) {
	return new Paragraph({
		spacing: { before: 80, after: 140, line: 276 },
		border: { left: { style: BorderStyle.SINGLE, size: 24, color: 'C65911', space: 8 } },
		indent: { left: 120 },
		children: [
			new TextRun({ text: 'Important: ', bold: true, size: 20, font: 'Calibri', color: 'C65911' }),
			new TextRun({ text, size: 20, font: 'Calibri' }),
		],
	});
}

function tip(text) {
	return new Paragraph({
		spacing: { before: 80, after: 140, line: 276 },
		border: { left: { style: BorderStyle.SINGLE, size: 24, color: '2E75B6', space: 8 } },
		indent: { left: 120 },
		children: [
			new TextRun({ text: 'Tip: ', bold: true, size: 20, font: 'Calibri', color: '1F4E79' }),
			new TextRun({ text, size: 20, font: 'Calibri' }),
		],
	});
}

function cell(text, width, opts = {}) {
	const { bold, shade } = opts;
	return new TableCell({
		borders,
		width: { size: width, type: WidthType.DXA },
		shading: shade ? { type: ShadingType.CLEAR, fill: shade } : undefined,
		children: [new Paragraph({
			spacing: { before: 60, after: 60 },
			children: [new TextRun({ text, bold: !!bold, size: 20, font: 'Calibri' })],
		})],
	});
}

function infoTable(rows) {
	const col1 = 3000, col2 = 6000;
	return new Table({
		width: { size: col1 + col2, type: WidthType.DXA },
		columnWidths: [col1, col2],
		rows: rows.map(([a, b], i) => new TableRow({
			children: [
				cell(a, col1, { bold: true, shade: i === 0 ? 'D6E3F0' : 'F2F2F2' }),
				cell(b, col2, { shade: i === 0 ? 'D6E3F0' : undefined, bold: i === 0 }),
			],
		})),
	});
}

const doc = new Document({
	styles: {
		heading1: {
			run: { font: 'Calibri', size: 28, bold: true, color: '1F4E79' },
			paragraph: { spacing: { before: 280, after: 140 }, keepNext: true },
		},
	},
	numbering: {
		config: [
			{
				reference: 'bullets',
				levels: [{
					level: 0, format: LevelFormat.BULLET, text: '•', alignment: AlignmentType.LEFT,
					style: { paragraph: { indent: { left: 720, hanging: 360 } } },
				}],
			},
			{
				reference: 'steps',
				levels: [{
					level: 0, format: LevelFormat.DECIMAL, text: '%1.', alignment: AlignmentType.LEFT,
					style: { paragraph: { indent: { left: 720, hanging: 360 } } },
				}],
			},
			{
				reference: 'verify',
				levels: [{
					level: 0, format: LevelFormat.DECIMAL, text: '%1.', alignment: AlignmentType.LEFT,
					style: { paragraph: { indent: { left: 720, hanging: 360 } } },
				}],
			},
		],
	},
	sections: [{
		properties: {
			page: {
				size: { width: 12240, height: 15840 },
				margin: { top: 1080, bottom: 1080, left: 1080, right: 1080 },
			},
		},
		headers: {
			default: new Header({
				children: [new Paragraph({
					border: { bottom: { style: BorderStyle.SINGLE, size: 12, color: '1F4E79', space: 6 } },
					spacing: { after: 120 },
					children: [
						new TextRun({ text: 'PRPack / Streamapac', bold: true, size: 18, font: 'Calibri', color: '1F4E79' }),
						new TextRun({ text: '  |  Streamapack_SPV_COA user manual', size: 18, font: 'Calibri', color: '666666' }),
					],
				})],
			}),
		},
		footers: {
			default: new Footer({
				children: [new Paragraph({
					alignment: AlignmentType.CENTER,
					border: { top: { style: BorderStyle.SINGLE, size: 6, color: 'CCCCCC', space: 6 } },
					children: [
						new TextRun({ text: 'Page ', size: 16, font: 'Calibri', color: '888888' }),
						new TextRun({ children: [PageNumber.CURRENT], size: 16, font: 'Calibri', color: '888888' }),
						new TextRun({ text: ' of ', size: 16, font: 'Calibri', color: '888888' }),
						new TextRun({ children: [PageNumber.TOTAL_PAGES], size: 16, font: 'Calibri', color: '888888' }),
					],
				})],
			}),
		},
		children: [
			new Paragraph({
				alignment: AlignmentType.CENTER,
				spacing: { after: 60 },
				children: [new TextRun({ text: 'USER MANUAL', bold: true, size: 20, font: 'Calibri', color: '2E75B6' })],
			}),
			new Paragraph({
				alignment: AlignmentType.CENTER,
				spacing: { after: 80 },
				children: [new TextRun({
					text: 'Streamapac SPV Chart of Accounts',
					bold: true, size: 34, font: 'Calibri', color: '1F4E79',
				})],
			}),
			new Paragraph({
				alignment: AlignmentType.CENTER,
				spacing: { after: 60 },
				children: [new TextRun({
					text: 'Folder: modules/Streamapack_SPV_COA',
					size: 22, font: 'Calibri', color: '555555',
				})],
			}),
			new Paragraph({
				alignment: AlignmentType.CENTER,
				spacing: { after: 240 },
				children: [new TextRun({
					text: 'For Ankur  ·  One-click browser install  ·  Version 2.4.1-1 / utf-8',
					size: 20, font: 'Calibri', italics: true, color: '666666',
				})],
			}),

			h1('1. Purpose (from plan)'),
			p('Install the Streamapac SPV Chart of Accounts package on a PRPack (FrontAccounting) server so administrators can select it when creating a new company.'),
			p('After a successful setup, Streamapac SPV COA appears in:'),
			bullet('Setup → Install/Activate Chart of Accounts — Installed 2.4.1-1, Encoding utf-8'),
			bullet('Setup → Create/Update Company → Database Script dropdown (new companies only)'),
			warn('Chart install does not rewrite existing company databases. Existing SPVs keep using the Streamapac GL Uploader. Only new companies created after install can use this chart as their Database Script.'),

			h1('2. Package details'),
			infoTable([
				['Item', 'Value'],
				['Server folder', 'modules/Streamapack_SPV_COA/'],
				['Package id', 'chart_en_US-Streamapac-SPV'],
				['Display name', 'Streamapac SPV COA'],
				['Version', '2.4.1-1'],
				['Encoding', 'utf-8'],
				['Type', 'Chart of Accounts (not a menu module)'],
				['Package file', 'dist/chart_en_US-Streamapac-SPV-2.4.1-1.pkg'],
				['SQL script', 'en_US-Streamapac-SPV.sql'],
				['Install page', '/modules/Streamapack_SPV_COA/INSTALL.php'],
			]),

			h1('3. What Ankur needs'),
			bullet('The zip containing the Streamapack_SPV_COA folder (from the team).'),
			bullet('Access to copy files into the PRPack modules folder on the server.'),
			bullet('Login to PRPack as Company 0 with rights to install charts.'),

			h1('4. Three easy steps'),
			p('Step 1 — Copy the folder', { bold: true, size: 24, color: '1F4E79' }),
			step('Unzip the package from the team.'),
			step('Copy the whole Streamapack_SPV_COA folder into the server modules folder.'),
			p('Required path:', { italics: true }),
			p('modules/Streamapack_SPV_COA/INSTALL.php', { bold: true, font: 'Consolas', size: 20 }),
			tip('You do not need a github_package folder. Use Streamapack_SPV_COA only.'),

			p('Step 2 — One-click install in the browser', { bold: true, size: 24, color: '1F4E79' }),
			step('Log in to PRPack as Company 0.'),
			step('Open this address (replace YOUR-SERVER with your real site, e.g. prpack.test):'),
			p('https://YOUR-SERVER/modules/Streamapack_SPV_COA/INSTALL.php', { bold: true, font: 'Consolas', size: 20 }),
			step('Click Install chart package.'),
			step('Wait for the Success message. No command line is required.'),

			p('Step 3 — Verify (same as plan)', { bold: true, size: 24, color: '1F4E79' }),
			new Paragraph({
				numbering: { reference: 'verify', level: 0 },
				spacing: { after: 100, line: 276 },
				children: [new TextRun({
					text: 'Setup → Install/Activate Chart of Accounts → find Streamapac SPV COA (Installed 2.4.1-1, Encoding utf-8).',
					size: 22, font: 'Calibri',
				})],
			}),
			new Paragraph({
				numbering: { reference: 'verify', level: 0 },
				spacing: { after: 100, line: 276 },
				children: [new TextRun({
					text: 'Setup → Create/Update Company → add a new company → Database Script shows Streamapac SPV COA.',
					size: 22, font: 'Calibri',
				})],
			}),
			tip('Database Script appears only when creating a new company, not when editing an existing one.'),

			h1('5. Using the chart for a new company'),
			bullet('Create/Update Company → enter company and database settings.'),
			bullet('Choose Database Script = Streamapac SPV COA.'),
			bullet('Set the new admin password → Add new.'),
			bullet('Log into the new company and confirm the chart loaded.'),

			h1('6. Out of scope (do not expect these)'),
			bullet('Auto-converting existing companies’ charts — use GL Uploader instead.'),
			bullet('Publishing to the official FrontAccounting remote repository — local install is enough.'),
			bullet('Activating an empty Streamapack_COA / Streamapack module under Install Extensions — that is not this chart.'),

			h1('7. Troubleshooting'),
			infoTable([
				['Problem', 'Fix'],
				['Login required on INSTALL.php', 'Log in first, then open the install page again.'],
				['Wrong company', 'Switch to Company 0, then open INSTALL.php again.'],
				['Package Missing', 'Confirm dist/chart_en_US-Streamapac-SPV-2.4.1-1.pkg is inside Streamapack_SPV_COA.'],
				['Looking under Modules / Extensions', 'Wrong place. Use Install Charts or Create Company Database Script.'],
				['Existing company chart unchanged', 'Expected. This package is for new companies only.'],
				['Still stuck', 'Send a screenshot of INSTALL.php to the team.'],
			]),

			h1('8. File checklist for the zip'),
			bullet('INSTALL.php'),
			bullet('dist/chart_en_US-Streamapac-SPV-2.4.1-1.pkg'),
			bullet('src/en_US-Streamapac-SPV.sql'),
			bullet('_init/config'),
			bullet('tools/ (build + install scripts)'),
			bullet('README.md and this user manual under docs/'),

			p('End of manual.', { italics: true, color: '666666' }),
		],
	}],
});

Packer.toBuffer(doc).then((buf) => {
	try {
		fs.writeFileSync(outFile, buf);
		console.log('Wrote', outFile);
	} catch (err) {
		if (err && err.code === 'EBUSY') {
			fs.writeFileSync(outFileAlt, buf);
			console.log('Primary locked; wrote', outFileAlt);
		} else {
			throw err;
		}
	}
}).catch((e) => { console.error(e); process.exit(1); });
