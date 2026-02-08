grammar GolampiGrammar;

start   : pg* EOF
        ;

pg      : decl | stmt
        ;

decl    : 'var' ID (',' ID)* type? ('=' expr (',' expr)*)?      # VarDcl
        | 'const' ID type '=' expr                              # ConstDcl
        | 'var' ID arrayType ('=' arrayType arrayLiteral)?      # ArrayDcl
        ;

arrayType       : ('[' expr ']')+ type                          # ArrayType
                ;

arrayLiteral    : '{' expr (',' expr)* '}'                      # ArrayLiteral
                ;

stmt    : expr                                                  # ExprStmt
        | '{' pg* '}'                                           # BlockStmt
        | 'if' expr stmt ('else' stmt)?                         # IfStmt
        | 'switch' expr '{' case* '}'                           # SwitchStmt
        | 'for' (forInit)? (';' expr)? (';' expr)?  stmt        # ForStmt
        | 'continue'    							            # ContinueStmt
        | 'break'    								            # BreakStmt
        | 'return' args?    						            # ReturnStmt
        ;

forInit : decl | expr
        ;

case    : 'case' expr (',' expr)* ':' stmt      # Case
        | 'default' ':' stmt                    # Default
        ;

expr    : '-' expr                              # Negate
    	| expr call+						    # Callee
        | expr op=('*'|'/'|'%') expr            # MulDivMod
        | expr op=('+'|'-') expr                # AddSub
        | expr op=('<'|'>'|'<='|'>=') expr      # Relational
        | expr op=('=='|'!=') expr              # Equality
        | expr op='&&' expr                     # And
        | expr op='||' expr                     # Or
        | <assoc=right> ID asgnOp expr          # Assign
        | '(' expr ')'                          # Parens
        | INT                                   # Int
        | FLOAT                                 # Float
        | BOOL                                  # Bool
        | STRING                                # String
        | ID                                    # Id
        ;

call    :'(' args? ')'	# FuncCall
	    | '.' ID		# Get
	    | '[' expr ']'	# ArrayAccess
        ;

args    : expr (',' expr)*
        ;

asgnOp  : '='
        | '+='
        | '-='
        | '*='
        | '/='
        ;

type    : 'int'
        | 'float'
        | 'bool'
        | 'rune'
        | 'string'
        ; 

ID      : [a-zA-Z_][a-zA-Z0-9_]*
        ;

INT     : [0-9]+
        ;

FLOAT   : [0-9]+ '.' [0-9]+
        ;

BOOL    : 'true' | 'false'
        ;

STRING  : '"' ( '\\' . | ~["\\] )* '"'
        ;

WS      : [ \t\r\n]+ -> skip
        ;

LINE_COMMENT    : '//' ~[\r\n]* -> channel(HIDDEN)
                ;

BLOCK_COMMENT   : '/*' .*? '*/' -> channel(HIDDEN)
                ;


// start : funcDcl+ EOF
//       ;

// funcDcl : 'func' ID '(' paramList? ')' stmt
//         ;

// paramList : param (',' param)*
//           ;

// param : ID
//       ;