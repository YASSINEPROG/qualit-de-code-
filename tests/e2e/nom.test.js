import { Selector } from 'testcafe';

// TD 08 - TestCafe : le nom saisi doit s'afficher en MAJUSCULES sur la page suivante.
fixture('Formulaire de saisie du nom')
    .page('http://localhost:8000/nom/index.html');

test('Le nom saisi est affiché en majuscules', async t => {
    await t
        .typeText('#nom', 'yassine')
        .click('#enregistrer')
        .expect(Selector('#resultat').innerText).eql('YASSINE');
});

test('Les accents sont aussi mis en majuscules', async t => {
    await t
        .typeText('#nom', 'élodie')
        .click('#enregistrer')
        .expect(Selector('#resultat').innerText).eql('ÉLODIE');
});

test('La page résultat est bien une autre page', async t => {
    await t
        .typeText('#nom', 'Ait Hammou')
        .click('#enregistrer')
        .expect(Selector('h1').innerText).eql('Nom enregistré')
        .expect(Selector('#resultat').innerText).eql('AIT HAMMOU');
});
