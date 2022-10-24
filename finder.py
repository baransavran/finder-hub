import socket
import mysql.connector

mydb = mysql.connector.connect(
    host="localhost",
    user="root",
    password="root",
    database="finder"
)

#sample logs
logs = ["#A=A#F=A#T=A#L=19,19#C=21#V=2.77#P=54#I=66077","#A=A#F=A#T=A#L=19,19#C=22#V=2.77#P=#I=66077", "#A=A#F=A#T=A#L=19,19#C=23#V=2.77#P=#I=66077",
"#A=A#F=A#T=A#L=19,19#C=24#V=2.77#P=8Not: MODUL 1 1\n01001007 22/10/10 14:25\n09-01-007 GiriÅŸ/Ã‡Ä±kÄ±ÅŸ    \n8Start   \n--------------------------------\n#I=66077"]

#Socket data
Alarm = ""
Failure=""
TestButton=""
SignalStr=""
VersionP = ""
PaneleData = ""
Identity= ""

#Enhanced with socket data
Fire=False
Malfunction=False
Active = True

try:
    s = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
    s.bind(("", 7060))
    s.listen(5)
    conn, addr = s.accept()
except:
    print("Socket Error!")

conn.settimeout(20)

while 1:
    try:
        data = conn.recv(16384).decode('Windows-1254')
    except socket.timeout:
        print("Socket timeout but ill continue ok :((")
        if Active:
            Alarm, Failure, TestButton, SignalStr, Counter, VersionP, PaneleData = None
            sql = "INSERT INTO changelogger (TimeOccured, AlarmS, FailureS, TestButtonS, SignalStr, Counter, Version, PaneleData, Identity, Active, Fire, Malfunction) VALUES (now(), %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)"
            val = ( Alarm, Failure, TestButton, SignalStr, None, VersionP, PaneleData, Identity, Active, Fire, Malfunction)
            mycursor.execute(sql, val)
            mydb.commit()
            print("Socket timeout record inserted.",data)
        Active = False
        continue
    except OSError:
        print("Data cannot received")

    Active = True

    #data = logs[-1]

    #print(data)
    parts = data.split('#')
    #print(parts)
    if (parts[1][2:]!=Alarm or 
        parts[2][2:]!=Failure or
        parts[3][2:]!=TestButton or
        parts[4][2:]!=SignalStr or
        parts[6][2:]!=VersionP or
        parts[7][2:]!=PaneleData or
        parts[8][2:]!=Identity
        ):
        if (parts[1]!=Alarm):
            Alarm = parts[1][2:]
        if (parts[2]!=Failure):
            Failure = parts[2][2:]
        if (parts[3]!=TestButton):
            TestButton = parts[3][2:]
        if (parts[4]!=SignalStr):
            SignalStr = parts[4][2:]
        if (parts[6]!=VersionP):
            VersionP = parts[6][2:]
        if (parts[7]!=PaneleData):
            PaneleData = parts[7][2:]
        if (parts[8]!=Identity):
            Identity = parts[8][2:]
        #check for fire or malf
        if(Alarm!="A" or ("Yangın" in PaneleData)):
            print("Yangın")
            Fire = True
        if(Failure!="A" or ("Arıza" in PaneleData) or ("Batarya" in PaneleData)):
            print("Arıza")
            Malfunction = True
        if("Reset" in PaneleData):
            print("Reset")
            Fire = False
            Malfunction = False
        
        mycursor = mydb.cursor()
        sql = "INSERT INTO changelogger (TimeOccured, AlarmS, FailureS, TestButtonS, SignalStr, Counter, Version, PaneleData, Identity, Active, Fire, Malfunction) VALUES (now(), %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)"
        val = ( Alarm, Failure, TestButton, SignalStr, parts[5][2:], VersionP, PaneleData, Identity, Active, Fire, Malfunction)
        for valtoencode in val:
            #print(type(valtoencode))
            if type(valtoencode) == str:
                valtoencode = valtoencode.encode("utf-8")
        mycursor.execute(sql, val)
        mydb.commit()
        print(mycursor.rowcount, "record inserted.",val)
        
s.close()

