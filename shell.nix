{ pkgs ? import <nixpkgs> {} }:

pkgs.mkShell {
  buildInputs = with pkgs; [
    php84
    php84Packages.composer
    sqlite
  ];

  shellHook = ''
    echo "PHP $(php -v | head -1) installed"
    echo "Composer $(composer --version | head -1)"
  '';
}
